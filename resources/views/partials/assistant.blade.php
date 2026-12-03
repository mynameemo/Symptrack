{{-- SympTrack website help assistant: floating chat widget. Included from layouts/frontend.blade.php. --}}
<style>
    /* Launcher: bottom-left, big emoji, gold pulse ring and a label so it's easy to spot. */
    .st-ai-launcher {
        position: fixed; left: 22px; bottom: 22px; z-index: 1080;
        display: flex; align-items: center; gap: .75rem;
    }
    .st-ai-fab {
        position: relative;
        width: 66px; height: 66px; border-radius: 50%; border: 0; padding: 0;
        display: grid; place-items: center; cursor: pointer;
        color: #fff; font-size: 2rem; line-height: 1;
        background: linear-gradient(135deg, var(--teal-light, #14a0a5), var(--teal-dark, #0a5457));
        /* White ring keeps the button visible on teal hero sections as well as light pages. */
        box-shadow: 0 0 0 3px #fff, 0 12px 30px -8px rgba(13, 115, 119, .7);
        transition: transform .2s ease;
    }
    .st-ai-fab::after {
        content: ""; position: absolute; inset: -3px; border-radius: 50%;
        box-shadow: 0 0 0 0 rgba(201, 148, 58, .7);
        animation: st-ai-pulse 2.4s ease-out infinite;
        pointer-events: none;
    }
    @keyframes st-ai-pulse {
        0%   { box-shadow: 0 0 0 0 rgba(201, 148, 58, .65); }
        70%  { box-shadow: 0 0 0 16px rgba(201, 148, 58, 0); }
        100% { box-shadow: 0 0 0 0 rgba(201, 148, 58, 0); }
    }
    .st-ai-fab:hover { transform: translateY(-2px) scale(1.05); }
    .st-ai-fab:focus-visible { outline: 3px solid var(--gold, #c9943a); outline-offset: 4px; }
    .st-ai-fab.is-open { font-size: 1.5rem; }
    .st-ai-fab.is-open::after { animation: none; }
    .st-ai-emoji { display: block; transform: translateY(1px); }

    .st-ai-label {
        position: relative;
        background: #fff; color: var(--ink, #1a1f2e);
        font-size: .86rem; font-weight: 600; white-space: nowrap;
        padding: .5rem .9rem; border-radius: 999px; cursor: pointer; border: 0;
        box-shadow: 0 8px 24px -8px rgba(26, 31, 46, .35);
        transition: opacity .2s ease, transform .2s ease;
    }
    .st-ai-label::before { /* small pointer towards the button */
        content: ""; position: absolute; left: -5px; top: 50%; width: 10px; height: 10px;
        background: #fff; transform: translateY(-50%) rotate(45deg); border-radius: 2px;
    }
    .st-ai-label .st-ai-wave { margin-right: .3rem; }
    .st-ai-launcher.is-open .st-ai-label { opacity: 0; transform: translateX(-6px); pointer-events: none; }

    .st-ai-panel {
        position: fixed; left: 22px; bottom: 104px; z-index: 1080;
        transform-origin: bottom left;
        width: 380px; max-width: calc(100vw - 32px);
        height: 560px; max-height: calc(100vh - 130px);
        display: flex; flex-direction: column; overflow: hidden;
        background: #fff; border-radius: 20px;
        box-shadow: 0 24px 60px -18px rgba(26, 31, 46, .45);
        opacity: 0; transform: translateY(12px) scale(.98); pointer-events: none;
        transition: opacity .2s ease, transform .2s ease;
    }
    .st-ai-panel.is-open { opacity: 1; transform: none; pointer-events: auto; }

    .st-ai-head {
        display: flex; align-items: center; gap: .7rem; padding: .95rem 1rem;
        color: #fff; background: linear-gradient(135deg, var(--ink, #1a1f2e), #0c2f33);
        border-bottom: 3px solid var(--gold, #c9943a);
    }
    .st-ai-avatar {
        width: 38px; height: 38px; flex-shrink: 0; border-radius: 12px; display: grid; place-items: center;
        background: linear-gradient(135deg, var(--teal-light, #14a0a5), var(--teal, #0d7377)); font-size: 1.1rem;
    }
    .st-ai-title { font-family: 'DM Serif Display', serif; font-size: 1.12rem; line-height: 1.1; color: #fff; margin: 0; }
    .st-ai-sub { font-size: .74rem; color: rgba(255,255,255,.65); margin: 0; display: flex; align-items: center; gap: .35rem; }
    .st-ai-sub::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: #34d399; }
    .st-ai-head-actions { margin-left: auto; display: flex; gap: .25rem; }
    .st-ai-icon-btn {
        width: 32px; height: 32px; border: 0; border-radius: 8px; background: transparent;
        color: rgba(255,255,255,.75); display: grid; place-items: center; cursor: pointer;
    }
    .st-ai-icon-btn:hover { background: rgba(255,255,255,.1); color: #fff; }

    .st-ai-body { flex: 1; overflow-y: auto; padding: 1rem; background: var(--bg, #f4f9f9); display: flex; flex-direction: column; gap: .7rem; }
    .st-ai-msg { max-width: 86%; padding: .65rem .85rem; border-radius: 14px; font-size: .9rem; line-height: 1.55; word-wrap: break-word; }
    .st-ai-msg p { margin: 0 0 .45rem; color: inherit; }
    .st-ai-msg p:last-child, .st-ai-msg ul:last-child { margin-bottom: 0; }
    .st-ai-msg ul { margin: 0 0 .45rem; padding-left: 1.1rem; }
    .st-ai-msg a { color: var(--teal, #0d7377); font-weight: 600; text-decoration: underline; }
    .st-ai-bot { align-self: flex-start; background: #fff; color: var(--ink, #1a1f2e); border: 1px solid var(--border, #d1e8e8); border-bottom-left-radius: 4px; }
    .st-ai-user { align-self: flex-end; color: #fff; background: linear-gradient(135deg, var(--teal-light, #14a0a5), var(--teal, #0d7377)); border-bottom-right-radius: 4px; }
    .st-ai-user a { color: #fff; }
    .st-ai-error { align-self: flex-start; background: #fff4f4; color: #9f1239; border: 1px solid #fecdd3; }

    .st-ai-typing { display: inline-flex; gap: 4px; padding: .2rem 0; }
    .st-ai-typing span { width: 7px; height: 7px; border-radius: 50%; background: var(--teal-light, #14a0a5); animation: st-ai-bounce 1.2s infinite ease-in-out; }
    .st-ai-typing span:nth-child(2) { animation-delay: .15s; }
    .st-ai-typing span:nth-child(3) { animation-delay: .3s; }
    @keyframes st-ai-bounce { 0%, 80%, 100% { transform: translateY(0); opacity: .5; } 40% { transform: translateY(-5px); opacity: 1; } }

    .st-ai-chips { display: flex; flex-wrap: wrap; gap: .4rem; }
    .st-ai-chip {
        border: 1px solid var(--border, #d1e8e8); background: #fff; color: var(--teal, #0d7377);
        border-radius: 999px; padding: .32rem .75rem; font-size: .8rem; font-weight: 500; cursor: pointer;
        transition: background .15s ease, border-color .15s ease;
    }
    .st-ai-chip:hover { background: var(--mint, #e6f7f7); border-color: var(--teal-light, #14a0a5); }

    .st-ai-foot { padding: .7rem .8rem .55rem; background: #fff; border-top: 1px solid var(--border, #d1e8e8); }
    .st-ai-form { display: flex; gap: .5rem; align-items: flex-end; }
    .st-ai-input {
        flex: 1; resize: none; border: 1px solid var(--border, #d1e8e8); border-radius: 12px;
        padding: .6rem .8rem; font: inherit; font-size: .9rem; max-height: 110px; outline: none; color: var(--ink, #1a1f2e);
    }
    .st-ai-input:focus { border-color: var(--teal-light, #14a0a5); box-shadow: 0 0 0 3px rgba(20,160,165,.15); }
    .st-ai-send {
        width: 42px; height: 42px; flex-shrink: 0; border: 0; border-radius: 12px; color: #fff; cursor: pointer;
        background: linear-gradient(135deg, var(--teal-light, #14a0a5), var(--teal, #0d7377)); font-size: 1rem;
    }
    .st-ai-send:disabled { opacity: .5; cursor: not-allowed; }
    .st-ai-disclaimer { margin: .45rem 0 0; font-size: .68rem; line-height: 1.4; color: var(--muted, #6b7280); text-align: center; }

    @media (max-width: 576px) {
        .st-ai-label { display: none; } /* just the button on phones */
    }
    @media (max-width: 480px) {
        .st-ai-panel { left: 8px; right: 8px; width: auto; max-width: none; bottom: 96px; height: calc(100vh - 118px); }
        .st-ai-launcher { left: 16px; bottom: 16px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .st-ai-panel, .st-ai-fab, .st-ai-label { transition: none; }
        .st-ai-fab::after, .st-ai-typing span { animation: none; }
    }
</style>

<div class="st-ai-launcher" id="stAiLauncher">
    <button type="button" class="st-ai-fab" id="stAiFab" aria-label="Open SympTrack assistant" aria-expanded="false" aria-controls="stAiPanel">
        <span class="st-ai-emoji" aria-hidden="true">💬</span>
    </button>
    <button type="button" class="st-ai-label" id="stAiLabel" tabindex="-1" aria-hidden="true">
        <span class="st-ai-wave">👋</span>Ask me anything
    </button>
</div>

<section class="st-ai-panel" id="stAiPanel" role="dialog" aria-label="SympTrack assistant" aria-hidden="true">
    <header class="st-ai-head">
        <div class="st-ai-avatar" aria-hidden="true"><i class="bi bi-activity"></i></div>
        <div>
            <p class="st-ai-title">SympTrack Assistant</p>
            <p class="st-ai-sub">Ask me anything about SympTrack</p>
        </div>
        <div class="st-ai-head-actions">
            <button type="button" class="st-ai-icon-btn" id="stAiReset" title="Start a new chat" aria-label="Start a new chat"><i class="bi bi-arrow-counterclockwise"></i></button>
            <button type="button" class="st-ai-icon-btn" id="stAiClose" title="Close" aria-label="Close assistant"><i class="bi bi-x-lg"></i></button>
        </div>
    </header>

    <div class="st-ai-body" id="stAiBody" aria-live="polite"></div>

    <footer class="st-ai-foot">
        <form class="st-ai-form" id="stAiForm">
            <textarea class="st-ai-input" id="stAiInput" rows="1" maxlength="1000" placeholder="Type your question…" aria-label="Your question"></textarea>
            <button type="submit" class="st-ai-send" id="stAiSend" aria-label="Send"><i class="bi bi-send-fill"></i></button>
        </form>
        <p class="st-ai-disclaimer">AI answers can be wrong and aren't medical advice. Please don't share personal health details here. In an emergency call 999 or 112.</p>
    </footer>
</section>

<script>
(function () {
    const endpoint = @json(route('assistant.chat'));
    const csrf = @json(csrf_token());
    const storeKey = 'stAssistantChat';
    const suggestions = ['What is SympTrack?', 'How do I log a symptom?', 'Is SympTrack free?', 'How can I contact you?'];
    const greeting = "Hi! 👋 I'm the SympTrack assistant. I can help with how the site works, your account, features and contacting the team. What would you like to know?";

    const fab = document.getElementById('stAiFab');
    const panel = document.getElementById('stAiPanel');
    const body = document.getElementById('stAiBody');
    const form = document.getElementById('stAiForm');
    const input = document.getElementById('stAiInput');
    const send = document.getElementById('stAiSend');

    let history = load();
    let busy = false;

    function load() {
        try { return JSON.parse(sessionStorage.getItem(storeKey)) || []; } catch (e) { return []; }
    }
    function save() {
        try { sessionStorage.setItem(storeKey, JSON.stringify(history.slice(-20))); } catch (e) { /* storage unavailable */ }
    }

    function escapeHtml(s) {
        return s.replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    }

    // Small, safe markdown subset: links (site paths, http(s), mailto, tel), **bold**, bullet lists, paragraphs.
    function render(text) {
        const inline = s => escapeHtml(s)
            .replace(/\[([^\]]+)\]\(((?:\/|https?:\/\/|mailto:|tel:)[^\s)]*)\)/g, (m, label, url) => {
                const external = /^https?:\/\//.test(url) && !url.startsWith(location.origin);
                return '<a href="' + url + '"' + (external ? ' target="_blank" rel="noopener"' : '') + '>' + label + '</a>';
            })
            .replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');

        const out = [];
        let list = null;
        text.split(/\n/).forEach(line => {
            const item = line.match(/^\s*(?:[-*•]|\d+[.)])\s+(.*)$/);
            if (item) {
                if (!list) { list = []; }
                list.push('<li>' + inline(item[1]) + '</li>');
                return;
            }
            if (list) { out.push('<ul>' + list.join('') + '</ul>'); list = null; }
            if (line.trim()) { out.push('<p>' + inline(line.trim()) + '</p>'); }
        });
        if (list) { out.push('<ul>' + list.join('') + '</ul>'); }
        return out.join('');
    }

    function bubble(role, text) {
        const el = document.createElement('div');
        el.className = 'st-ai-msg ' + (role === 'user' ? 'st-ai-user' : role === 'error' ? 'st-ai-error' : 'st-ai-bot');
        el.innerHTML = role === 'user' ? '<p>' + escapeHtml(text) + '</p>' : render(text);
        body.appendChild(el);
        body.scrollTop = body.scrollHeight;
        return el;
    }

    function renderAll() {
        body.innerHTML = '';
        bubble('assistant', greeting);
        if (!history.length) {
            const chips = document.createElement('div');
            chips.className = 'st-ai-chips';
            suggestions.forEach(q => {
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'st-ai-chip';
                b.textContent = q;
                b.addEventListener('click', () => ask(q));
                chips.appendChild(b);
            });
            body.appendChild(chips);
        }
        history.forEach(m => bubble(m.role, m.content));
    }

    function setOpen(open) {
        panel.classList.toggle('is-open', open);
        fab.classList.toggle('is-open', open);
        fab.setAttribute('aria-expanded', String(open));
        panel.setAttribute('aria-hidden', String(!open));
        document.getElementById('stAiLauncher').classList.toggle('is-open', open);
        fab.setAttribute('aria-label', open ? 'Close SympTrack assistant' : 'Open SympTrack assistant');
        fab.innerHTML = '<span class="st-ai-emoji" aria-hidden="true">' + (open ? '✕' : '💬') + '</span>';
        if (open) { setTimeout(() => input.focus(), 150); }
    }

    async function ask(question) {
        question = question.trim();
        if (!question || busy) { return; }
        busy = true;
        send.disabled = true;

        const chips = body.querySelector('.st-ai-chips');
        if (chips) { chips.remove(); }

        history.push({ role: 'user', content: question });
        save();
        bubble('user', question);
        input.value = '';
        input.style.height = '';

        const typing = bubble('assistant', '');
        typing.innerHTML = '<span class="st-ai-typing" aria-label="Assistant is typing"><span></span><span></span><span></span></span>';

        // Drop the unanswered question so it isn't resent as context next time.
        const failed = message => {
            typing.remove();
            history.pop();
            save();
            bubble('error', message);
        };

        try {
            const res = await fetch(endpoint, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/x-ndjson, application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ messages: history.slice(-8) }),
            });

            // Errors (limits, validation, nothing available) come back as plain JSON.
            if (!(res.headers.get('Content-Type') || '').includes('ndjson') || !res.body) {
                const data = await res.json().catch(() => ({}));
                failed(data.message || (res.status === 419 ? 'Your session expired. Please refresh the page.' : 'Sorry, something went wrong. Please try again.'));
                return;
            }

            // The answer streams in as JSON lines: {"t": "..."} pieces, then {"done": true} or {"error": "..."}.
            const reader = res.body.getReader();
            const decoder = new TextDecoder();
            let pending = '', reply = '', error = null, done = false;

            while (!done) {
                const chunk = await reader.read();
                if (chunk.done) { break; }
                pending += decoder.decode(chunk.value, { stream: true });

                let nl;
                while ((nl = pending.indexOf('\n')) >= 0) {
                    const line = pending.slice(0, nl).trim();
                    pending = pending.slice(nl + 1);
                    if (!line) { continue; }
                    let msg;
                    try { msg = JSON.parse(line); } catch (e) { continue; }

                    if (msg.t) {
                        reply += msg.t;
                        typing.innerHTML = render(reply);
                        body.scrollTop = body.scrollHeight;
                    } else if (msg.error) {
                        error = msg.error;
                        done = true;
                    } else if (msg.done) {
                        done = true;
                    }
                }
            }

            if (error || !reply.trim()) {
                failed(error || 'Sorry, something went wrong. Please try again.');
                return;
            }

            history.push({ role: 'assistant', content: reply });
            save();
        } catch (e) {
            failed("I couldn't reach the server. Check your connection and try again.");
        } finally {
            busy = false;
            send.disabled = false;
            input.focus();
        }
    }

    fab.addEventListener('click', () => setOpen(!panel.classList.contains('is-open')));
    document.getElementById('stAiLabel').addEventListener('click', () => setOpen(true));
    document.getElementById('stAiClose').addEventListener('click', () => { setOpen(false); fab.focus(); });
    document.getElementById('stAiReset').addEventListener('click', () => { history = []; save(); renderAll(); input.focus(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && panel.classList.contains('is-open')) { setOpen(false); fab.focus(); } });

    form.addEventListener('submit', e => { e.preventDefault(); ask(input.value); });
    input.addEventListener('keydown', e => { if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); ask(input.value); } });
    input.addEventListener('input', () => { input.style.height = 'auto'; input.style.height = Math.min(input.scrollHeight, 110) + 'px'; });

    renderAll();
})();
</script>
