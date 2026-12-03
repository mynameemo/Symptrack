<?php

namespace App\Services;

use App\Models\About;
use App\Models\Call;
use App\Models\Carousel;
use App\Models\Contact;
use App\Models\Footer;
use App\Models\Location;
use App\Models\MedicalCondition;
use App\Models\Medicine;
use App\Models\MentalHealthCondition;
use App\Models\Mission;
use App\Models\Symptom;
use App\Models\Trigger;
use App\Models\Value;
use App\Models\WTE;
use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Builds a plain-text snapshot of everything the public site says, for the AI assistant.
 * Content comes from the CMS tables (editable in /admin) plus the static FAQ page,
 * and is cached briefly so each chat message doesn't re-query everything.
 */
class SiteKnowledge
{
    public const CACHE_KEY = 'assistant.site_knowledge';

    public function get(): string
    {
        return Cache::remember(self::CACHE_KEY, now()->addMinutes(10), fn () => $this->build());
    }

    public static function forget(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    protected function build(): string
    {
        $sections = [
            'SITE MAP (paths on this website)' => $this->siteMap(),
            'HOMEPAGE HIGHLIGHTS' => $this->section(fn () => Carousel::query()
                ->where('is_active', 1)
                ->orderBy('order')
                ->get()
                ->map(fn ($c) => $this->line($c->title, $c->description))),
            'ABOUT SYMPTRACK' => $this->section(fn () => About::all()
                ->map(fn ($a) => $this->line($a->about_title, $a->about_description))),
            'MISSION' => $this->section(fn () => Mission::all()
                ->map(fn ($m) => $this->line($m->mission_title, $m->mission_description))),
            'VALUES' => $this->section(fn () => Value::all()
                ->map(fn ($v) => $this->line($v->value_title, $v->value_description))),
            'WHAT TO EXPECT' => $this->section(fn () => WTE::all()
                ->map(fn ($w) => $this->line($w->wte_heading, $w->wte_description))),
            'CONTACT DETAILS (from the CMS)' => $this->contactDetails(),
            'HOME PAGE TEXT' => $this->pageText('welcome.blade.php'),
            'ABOUT PAGE TEXT' => $this->pageText('pages/about.blade.php'),
            'CONTACT PAGE TEXT' => $this->pageText('pages/contact.blade.php'),
            'FOOTER (shown on every page)' => $this->pageText('layouts/frontend.blade.php', '//footer'),
            'FREQUENTLY ASKED QUESTIONS' => $this->faqs(),
            'SYMPTOMS USERS CAN TRACK' => $this->names(Symptom::class),
            'TRIGGERS USERS CAN RECORD' => $this->names(Trigger::class),
            'MEDICINES IN THE APP' => $this->names(Medicine::class),
            'MEDICAL CONDITIONS USERS CAN ADD TO THEIR PROFILE' => $this->names(MedicalCondition::class),
            'MENTAL HEALTH CONDITIONS USERS CAN ADD TO THEIR PROFILE' => $this->names(MentalHealthCondition::class),
        ];

        $out = '';
        foreach ($sections as $title => $body) {
            $body = trim($body);
            if ($body !== '') {
                $out .= "## {$title}\n{$body}\n\n";
            }
        }

        return trim($out);
    }

    protected function siteMap(): string
    {
        return implode("\n", [
            '- / : Home page',
            '- /about : About us (story, mission, values, what to expect)',
            '- /contact : Contact page and contact form',
            '- /FAQs : Frequently asked questions',
            '- /register : Create a free account ("Get Started" button)',
            '- /login : Log in',
            '- /dashboard : Personal dashboard with an overview and AI pattern insights (requires login)',
            '- /add_symptom : Log a symptom with severity 1-10, duration, trigger, medication and notes (requires login)',
            '- /symptom_history : See all previously logged symptoms (requires login)',
            '- /myProfile : Update personal information, password and profile photo (requires login)',
        ]);
    }

    protected function contactDetails(): string
    {
        return $this->section(function () {
            $lines = collect();

            foreach (Contact::all() as $c) {
                $lines->push($this->line('Email', collect([$c->contact_email1, $c->contact_email2])->filter()->implode(', ')));
            }
            foreach (Call::all() as $c) {
                $lines->push($this->line('Phone', collect([$c->contact_number1, $c->contact_number2])->filter()->implode(', ')));
            }
            foreach (Location::all() as $l) {
                $lines->push($this->line($l->contact_heading ?: 'Location', trim($l->contact_information . ' ' . $l->contact_option)));
            }
            foreach (Footer::all() as $f) {
                $lines->push($this->line('Footer contact', collect([$f->footer_email, $f->footer_phone, $f->footer_address])->filter()->implode(' | ')));
            }

            return $lines;
        });
    }

    /** Reads question/answer pairs straight from the FAQ page so the assistant never drifts from it. */
    protected function faqs(): string
    {
        try {
            $path = resource_path('views/pages/FAQs.blade.php');
            if (! is_file($path)) {
                return '';
            }

            $dom = new DOMDocument();
            libxml_use_internal_errors(true);
            $dom->loadHTML('<?xml encoding="utf-8"?>' . file_get_contents($path));
            libxml_clear_errors();
            $xpath = new DOMXPath($dom);

            $lines = [];
            $nodes = $xpath->query("//*[contains(@class,'faq-category')] | //*[contains(@class,'faq-item')]");
            foreach ($nodes as $node) {
                $class = ' ' . $node->getAttribute('class') . ' ';
                if (str_contains($class, ' faq-category ')) {
                    $lines[] = "\n[" . $this->clean($node->textContent) . ']';
                    continue;
                }
                $q = $xpath->query(".//*[contains(@class,'faq-question')]//h5", $node)->item(0);
                $a = $xpath->query(".//*[contains(@class,'faq-answer-inner')]", $node)->item(0);
                if ($q && $a) {
                    $lines[] = 'Q: ' . $this->clean($q->textContent) . "\nA: " . $this->clean($a->textContent);
                }
            }

            return trim(implode("\n", $lines));
        } catch (Throwable $e) {
            Log::warning('Assistant: could not parse FAQ page', ['error' => $e->getMessage()]);

            return '';
        }
    }

    /**
     * Visible text typed directly into a Blade page (headings, paragraphs, contact cards).
     * Blade echoes/directives are removed, so database-driven parts come from the CMS sections instead.
     */
    protected function pageText(string $view, string $xpathQuery = '//body'): string
    {
        try {
            $path = resource_path('views/' . $view);
            if (! is_file($path)) {
                return '';
            }

            $src = file_get_contents($path);
            $src = preg_replace('/\{\{--.*?--\}\}/s', ' ', $src);           // Blade comments
            $src = preg_replace('/\{\{.*?\}\}|\{!!.*?!!\}/s', ' ', $src);    // Blade echoes
            $src = preg_replace('/^\s*@\w+.*$/m', ' ', $src);               // Blade directive lines

            $dom = new DOMDocument();
            libxml_use_internal_errors(true);
            $dom->loadHTML('<?xml encoding="utf-8"?><html><body>' . $src . '</body></html>');
            libxml_clear_errors();
            $xpath = new DOMXPath($dom);

            foreach (iterator_to_array($xpath->query('//style | //script | //noscript | //svg | //form | //nav | //button | //select')) as $junk) {
                $junk->parentNode?->removeChild($junk);
            }

            $chunks = [];
            foreach ($xpath->query($xpathQuery) as $root) {
                foreach ($xpath->query('.//text()', $root) as $node) {
                    $t = $this->clean($node->textContent);
                    // Skip stray symbols such as carousel arrows, but keep words and phone numbers.
                    if (mb_strlen($t) > 1 && preg_match('/\p{L}|\d{3}/u', $t)) {
                        $chunks[] = $t;
                    }
                }
            }

            // Collapse repeats (e.g. the same card rendered twice) and keep the prompt small.
            return mb_substr(implode(' · ', array_unique($chunks)), 0, 3500);
        } catch (Throwable $e) {
            Log::warning('Assistant: could not read page text', ['view' => $view, 'error' => $e->getMessage()]);

            return '';
        }
    }

    protected function names(string $model): string
    {
        return $this->section(fn () => collect([$model::query()->orderBy('name')->pluck('name')->filter()->implode(', ')]));
    }

    /** Runs one section's query, so a missing table or column never breaks the whole assistant. */
    protected function section(callable $fn): string
    {
        try {
            return collect($fn())->filter()->implode("\n");
        } catch (Throwable $e) {
            Log::warning('Assistant: knowledge section failed', ['error' => $e->getMessage()]);

            return '';
        }
    }

    protected function line(?string $title, ?string $body): ?string
    {
        $title = $this->clean($title);
        $body = $this->clean($body);

        if ($title === '' && $body === '') {
            return null;
        }

        return '- ' . ($title !== '' && $body !== '' ? "{$title}: {$body}" : $title . $body);
    }

    protected function clean(?string $text): string
    {
        $text = html_entity_decode(strip_tags((string) $text), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', $text));
    }
}
