@extends('layouts.frontend')
@section('content')

    <!-- Hero -->
    <section class="hero-below-nav faq-hero">
        <div class="container">
            <div class="col-lg-8 mx-auto text-center">
                <div class="hero-badge"><i class="bi bi-question-circle me-1"></i> Help Centre</div>
                <h1 class="display-4 fw-bold mb-3">Frequently Asked Questions</h1>
                <p class="lead mb-4">Find answers to the most common questions about SympTrack</p>
                <div class="faq-search-wrap mx-auto">
                    <i class="bi bi-search faq-search-icon"></i>
                    <input type="text" id="faqSearch" class="faq-search-input" placeholder="Search questions…">
                </div>
            </div>
        </div>
    </section>

    <style>
        /* Hero: shorter than the site-wide hero, with light text on the dark teal background */
        .faq-hero { min-height: 52vh; }
        .faq-hero h1 { color: #fff; }
        .faq-hero .lead { color: rgba(255,255,255,.82); }

        /* Search */
        .faq-search-wrap { position: relative; max-width: 480px; }
        .faq-search-icon { position: absolute; left: 1.1rem; top: 50%; transform: translateY(-50%); color: var(--teal); font-size: 1.05rem; }
        .faq-search-input {
            width: 100%; padding: .85rem 1.2rem .85rem 2.8rem;
            border-radius: 50px; border: none;
            background: rgba(255,255,255,.18); backdrop-filter: blur(8px);
            color: #fff; font-size: .95rem;
            outline: none; box-shadow: 0 4px 20px rgba(0,0,0,.15);
            transition: background .25s;
        }
        .faq-search-input::placeholder { color: rgba(255,255,255,.7); }
        .faq-search-input:focus { background: rgba(255,255,255,.28); }

        /* Category pill */
        .faq-category {
            display: inline-flex; align-items: center; gap: .5rem;
            background: linear-gradient(135deg, var(--teal-dark), var(--teal));
            color: #fff; font-size: .78rem; font-weight: 700; letter-spacing: .08em;
            text-transform: uppercase; padding: .35rem 1rem; border-radius: 50px;
            margin: 2.5rem 0 1.2rem; box-shadow: 0 4px 12px rgba(13,115,119,.25);
        }

        /* FAQ card */
        .faq-item {
            background: #fff; border-radius: 16px;
            border: 1px solid var(--border); margin-bottom: .8rem;
            box-shadow: 0 2px 12px rgba(13,115,119,.05);
            overflow: hidden; transition: box-shadow .25s;
        }
        .faq-item:hover { box-shadow: 0 8px 28px rgba(13,115,119,.12); }
        .faq-question {
            display: flex; justify-content: space-between; align-items: center;
            padding: 1.15rem 1.4rem; cursor: pointer; user-select: none;
            gap: 1rem;
        }
        .faq-question h5 { margin: 0; font-size: .97rem; font-weight: 600; color: var(--ink); }
        .faq-chevron {
            flex-shrink: 0; width: 30px; height: 30px; border-radius: 50%;
            background: var(--mint); color: var(--teal);
            display: flex; align-items: center; justify-content: center;
            font-size: .85rem; transition: transform .3s ease, background .25s;
        }
        .faq-item.open .faq-chevron { transform: rotate(180deg); background: var(--teal); color: #fff; }
        .faq-answer {
            max-height: 0; overflow: hidden;
            transition: max-height .4s ease, padding .3s ease;
            padding: 0 1.4rem;
        }
        .faq-answer-inner { padding-bottom: 1.2rem; color: var(--muted); font-size: .92rem; line-height: 1.7; }
        .faq-answer-inner a { font-weight: 600; text-decoration: underline; text-underline-offset: 2px; }
        .faq-answer-inner strong { color: var(--ink); }
        .faq-item.open .faq-answer { max-height: 400px; }

        /* No results */
        .no-results { display: none; text-align: center; padding: 3rem 1rem; color: var(--muted); }
        .no-results i { font-size: 3rem; color: var(--teal-light); margin-bottom: 1rem; display: block; }

        /* CTA strip */
        .faq-cta {
            background: linear-gradient(135deg, var(--teal-dark), var(--ink));
            border-radius: 22px; padding: 3rem 2rem; text-align: center;
            margin-top: 3rem; color: #fff;
        }
        .faq-cta h3 { font-family: 'DM Serif Display', serif; margin-bottom: .6rem; color: #fff; }
        .faq-cta p  { color: rgba(255,255,255,.8); margin-bottom: 1.5rem; }
        .faq-cta .btn-cta {
            background: var(--gold); color: #fff; border: none;
            padding: .75rem 2rem; border-radius: 50px;
            font-weight: 700; font-size: .95rem; text-decoration: none;
            transition: opacity .2s, transform .2s; display: inline-block;
        }
        .faq-cta .btn-cta:hover { opacity: .9; transform: translateY(-2px); }
    </style>

    <!-- FAQ Content -->
    <section class="py-5" style="background: var(--bg);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">

                    <div class="no-results" id="noResults">
                        <i class="bi bi-search"></i>
                        <h5>No results found</h5>
                        <p>Try different keywords or <a href="/contact">contact our support team</a>.</p>
                    </div>

                    <div id="faqContainer">

                        <!-- Getting Started -->
                        <div class="faq-category" data-category><i class="bi bi-rocket-takeoff"></i> Getting Started</div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <h5>What is SympTrack?</h5>
                                <span class="faq-chevron"><i class="bi bi-chevron-down"></i></span>
                            </div>
                            <div class="faq-answer">
                                <div class="faq-answer-inner">SympTrack is a free web app for keeping a record of how you feel. You can log symptoms with their severity, duration, triggers and any medication you took, look back over your history, and get an AI summary of patterns in your recent entries.</div>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <h5>How do I create an account?</h5>
                                <span class="faq-chevron"><i class="bi bi-chevron-down"></i></span>
                            </div>
                            <div class="faq-answer">
                                <div class="faq-answer-inner">Click <strong>Get Started</strong> in the top navigation and fill in your name, email, phone number, gender, address and a password (at least 8 characters). You can also add any medical or mental health conditions you have, which is optional. You're signed in as soon as you register.</div>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <h5>Does SympTrack cost anything?</h5>
                                <span class="faq-chevron"><i class="bi bi-chevron-down"></i></span>
                            </div>
                            <div class="faq-answer">
                                <div class="faq-answer-inner">No. SympTrack is free to use, and there are no paid plans.</div>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <h5>Is there a mobile app?</h5>
                                <span class="faq-chevron"><i class="bi bi-chevron-down"></i></span>
                            </div>
                            <div class="faq-answer">
                                <div class="faq-answer-inner">Not a separate app. SympTrack is a website that works in the browser on your phone, tablet or computer, so there's nothing to install.</div>
                            </div>
                        </div>

                        <!-- Account Management -->
                        <div class="faq-category" data-category><i class="bi bi-person-gear"></i> Your Account</div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <h5>How do I reset my password?</h5>
                                <span class="faq-chevron"><i class="bi bi-chevron-down"></i></span>
                            </div>
                            <div class="faq-answer">
                                <div class="faq-answer-inner">On the <a href="/login">login page</a>, click <strong>Forgot password?</strong> and enter your email address. We'll email you a link to choose a new password. If it doesn't arrive within a few minutes, check your spam folder.</div>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <h5>How do I update my profile?</h5>
                                <span class="faq-chevron"><i class="bi bi-chevron-down"></i></span>
                            </div>
                            <div class="faq-answer">
                                <div class="faq-answer-inner">Log in and open <a href="/myProfile">My Profile</a>. There you can update your name, email, phone number, gender and address, change your password and upload a profile photo.</div>
                            </div>
                        </div>

                        <!-- Tracking -->
                        <div class="faq-category" data-category><i class="bi bi-activity"></i> Tracking Symptoms</div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <h5>How do I log a symptom?</h5>
                                <span class="faq-chevron"><i class="bi bi-chevron-down"></i></span>
                            </div>
                            <div class="faq-answer">
                                <div class="faq-answer-inner">Log in, open the <strong>Dashboard</strong> menu and choose <a href="/add_symptom">Add Symptom</a>. Enter the symptom, when it happened, how severe it was (1–10) and how long it lasted. You can also add a trigger, any medication and dosage you took, and notes. Then save.</div>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <h5>Where can I see my past entries?</h5>
                                <span class="faq-chevron"><i class="bi bi-chevron-down"></i></span>
                            </div>
                            <div class="faq-answer">
                                <div class="faq-answer-inner">Open the <strong>Dashboard</strong> menu and choose <a href="/symptom_history">Symptom History</a>. All your entries are listed there, and you can delete any you no longer want.</div>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <h5>What are AI Insights?</h5>
                                <span class="faq-chevron"><i class="bi bi-chevron-down"></i></span>
                            </div>
                            <div class="faq-answer">
                                <div class="faq-answer-inner">On your <a href="/dashboard">Dashboard</a>, click <strong>Generate</strong> in the AI Insights card for a short summary of patterns in your 20 most recent entries. To create it, those entries and the conditions on your profile are sent to Google's Gemini AI service, and only when you click Generate. Insights are not a diagnosis, so always talk to a doctor about what you notice.</div>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <h5>Can I export my data or set reminders?</h5>
                                <span class="faq-chevron"><i class="bi bi-chevron-down"></i></span>
                            </div>
                            <div class="faq-answer">
                                <div class="faq-answer-inner">Not yet. Exporting and reminders aren't available at the moment. You can see all of your entries in <a href="/symptom_history">Symptom History</a>.</div>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <h5>What can the chat assistant help with?</h5>
                                <span class="faq-chevron"><i class="bi bi-chevron-down"></i></span>
                            </div>
                            <div class="faq-answer">
                                <div class="faq-answer-inner">The chat button in the bottom-left corner answers questions about SympTrack and how to use the site. Your questions are sent to Google's Gemini AI service to write the answers. It can't see your account or your symptom entries, and it can't give medical advice. Please don't type personal health details into it.</div>
                            </div>
                        </div>

                        <!-- Privacy & Safety -->
                        <div class="faq-category" data-category><i class="bi bi-shield-lock"></i> Privacy &amp; Safety</div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <h5>Who can see my health information?</h5>
                                <span class="faq-chevron"><i class="bi bi-chevron-down"></i></span>
                            </div>
                            <div class="faq-answer">
                                <div class="faq-answer-inner">Your entries are tied to your account, and only you can view them on the site when logged in. SympTrack administrators can access records to run and support the service. We don't sell your data. The only time your entries leave SympTrack is when you click Generate for AI Insights (see above).</div>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <h5>How is my account protected?</h5>
                                <span class="faq-chevron"><i class="bi bi-chevron-down"></i></span>
                            </div>
                            <div class="faq-answer">
                                <div class="faq-answer-inner">Your password is stored in hashed form, never as plain text, and your health pages are only available after you log in. To stay safe, use a strong password you don't use elsewhere, and log out when you're on a shared device.</div>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <h5>Is SympTrack medical advice?</h5>
                                <span class="faq-chevron"><i class="bi bi-chevron-down"></i></span>
                            </div>
                            <div class="faq-answer">
                                <div class="faq-answer-inner">No. SympTrack helps you keep a record to share with your doctor. It doesn't diagnose or treat anything. <strong>In an emergency, call 999 or 112, or go to the nearest hospital.</strong></div>
                            </div>
                        </div>

                    </div><!-- /#faqContainer -->

                    <!-- CTA -->
                    <div class="faq-cta">
                        <h3>Still have questions?</h3>
                        <p>Can't find the answer you're looking for? Our team is happy to help.</p>
                        <a href="/contact" class="btn-cta"><i class="bi bi-chat-dots me-2"></i>Contact Support</a>
                    </div>

                </div>
            </div>
        </div>
    </section>

    {{-- Bootstrap JS is already loaded by layouts/frontend; loading it twice breaks the nav dropdowns. --}}
    <script>
        // Accordion
        document.querySelectorAll('.faq-question').forEach(q => {
            q.addEventListener('click', () => {
                const item = q.parentElement;
                const isOpen = item.classList.contains('open');
                document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('open'));
                if (!isOpen) item.classList.add('open');
            });
        });

        // Search
        const searchInput = document.getElementById('faqSearch');
        searchInput.addEventListener('input', () => {
            const term = searchInput.value.toLowerCase().trim();
            const items = document.querySelectorAll('.faq-item');
            const categories = document.querySelectorAll('[data-category]');
            let any = false;

            if (!term) {
                items.forEach(i => i.style.display = '');
                categories.forEach(c => c.style.display = '');
                document.getElementById('noResults').style.display = 'none';
                return;
            }
            items.forEach(i => i.style.display = 'none');
            categories.forEach(c => c.style.display = 'none');
            items.forEach(item => {
                const text = item.textContent.toLowerCase();
                if (text.includes(term)) {
                    item.style.display = '';
                    any = true;
                    let prev = item.previousElementSibling;
                    while (prev) {
                        if (prev.hasAttribute('data-category')) { prev.style.display = ''; break; }
                        prev = prev.previousElementSibling;
                    }
                }
            });
            document.getElementById('noResults').style.display = any ? 'none' : 'block';
        });

        // Active nav
        document.querySelectorAll('.nav-link').forEach(l => {
            if (l.href === location.href) l.classList.add('active');
        });
    </script>

@endsection
