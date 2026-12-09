@php
    $popupEnabled = ! in_array(strtolower(trim((string) ($cms['dubai_popup_enabled'] ?? '1'))), ['0', 'false', 'no', 'off'], true);
    $popupCtaUrl = $cms['dubai_popup_cta_url'] ?? '/dubai';
    $intakes = array_values(array_filter(array_map('trim', preg_split('/[|,]/', $cms['dubai_popup_intakes'] ?? 'January | May | September') ?: [])));
    $highlights = array_values(array_filter([
        $cms['dubai_popup_highlight_one'] ?? 'Admissions, scholarships and course shortlisting',
        $cms['dubai_popup_highlight_two'] ?? 'Student visa, accommodation and pre-departure support',
        $cms['dubai_popup_highlight_three'] ?? 'Undergraduate and postgraduate options',
    ]));
@endphp

@if($popupEnabled)
    <style>
        .tg-dubai-popup{position:fixed;z-index:10000;inset:0;display:grid;visibility:hidden;place-items:center;padding:20px;opacity:0;transition:opacity .22s ease,visibility .22s ease}.tg-dubai-popup.is-open{visibility:visible;opacity:1}.tg-dubai-popup__backdrop{position:absolute;inset:0;border:0;background:rgba(4,15,36,.74);backdrop-filter:blur(8px);cursor:pointer}.tg-dubai-popup__dialog{position:relative;display:grid;overflow:hidden;width:min(940px,100%);max-height:calc(100vh - 40px);grid-template-columns:.85fr 1.15fr;border:1px solid rgba(255,255,255,.62);border-radius:30px;background:#fff;box-shadow:0 32px 90px rgba(4,15,36,.38);transform:translateY(18px) scale(.98);transition:transform .24s ease}.tg-dubai-popup.is-open .tg-dubai-popup__dialog{transform:translateY(0) scale(1)}.tg-dubai-popup__visual{position:relative;display:flex;min-height:560px;align-items:flex-end;justify-content:center;overflow:hidden;padding:38px 22px 0;background:linear-gradient(145deg,#0e2145 0%,#184a80 58%,#f3951e 160%)}.tg-dubai-popup__visual::before{position:absolute;top:32px;left:28px;width:170px;height:170px;border:1px solid rgba(255,255,255,.18);border-radius:50%;box-shadow:0 0 0 36px rgba(255,255,255,.04),0 0 0 74px rgba(255,255,255,.025);content:''}.tg-dubai-popup__visual img{position:relative;z-index:1;display:block;width:min(100%,410px);height:auto;max-height:500px;object-fit:contain;object-position:bottom}.tg-dubai-popup__visual-copy{position:absolute;z-index:2;top:30px;right:24px;left:24px;color:#fff}.tg-dubai-popup__visual-copy small{display:block;color:#ffcf67;font-size:11px;font-weight:800;letter-spacing:.14em;text-transform:uppercase}.tg-dubai-popup__visual-copy strong{display:block;max-width:290px;margin-top:8px;font-size:25px;line-height:1.08;letter-spacing:-.035em}.tg-dubai-popup__content{position:relative;display:flex;min-width:0;flex-direction:column;justify-content:center;overflow-y:auto;padding:38px 42px}.tg-dubai-popup__close{position:absolute;z-index:3;top:17px;right:17px;display:grid;width:44px;height:44px;place-items:center;border:1px solid #e1e7ef;border-radius:14px;background:#fff;color:#0e2145;cursor:pointer;transition:border-color .2s ease,color .2s ease,transform .2s ease}.tg-dubai-popup__close:hover{border-color:#e31e24;color:#e31e24;transform:rotate(4deg)}.tg-dubai-popup__close svg{width:20px;height:20px;fill:none;stroke:currentColor;stroke-linecap:round;stroke-width:2}.tg-dubai-popup__eyebrow{display:inline-flex;align-items:center;align-self:flex-start;gap:9px;color:#e31e24;font-size:11px;font-weight:800;letter-spacing:.14em;text-transform:uppercase}.tg-dubai-popup__eyebrow::before{width:26px;height:2px;background:currentColor;content:''}.tg-dubai-popup h2{max-width:500px;margin:13px 48px 0 0;color:#0e2145;font-size:clamp(30px,3.2vw,42px);line-height:1.04;font-weight:800;letter-spacing:-.045em;text-wrap:balance}.tg-dubai-popup__copy{max-width:520px;margin:13px 0 0;color:#617087;font-size:14px;line-height:1.58}.tg-dubai-popup__intakes{display:flex;align-items:center;flex-wrap:wrap;gap:8px;margin-top:17px}.tg-dubai-popup__intakes>span:first-child{margin-right:2px;color:#0e2145;font-size:11px;font-weight:800;text-transform:uppercase}.tg-dubai-popup__intake{padding:7px 10px;border:1px solid rgba(227,30,36,.2);border-radius:999px;background:#fff4f1;color:#b52429;font-size:11px;font-weight:800}.tg-dubai-popup__details{display:grid;gap:9px;margin:18px 0 0;padding:0;list-style:none}.tg-dubai-popup__details li{display:grid;grid-template-columns:22px 1fr;align-items:start;gap:9px;color:#4e5e75;font-size:13px;line-height:1.45}.tg-dubai-popup__details svg{width:20px;height:20px;margin-top:1px;padding:4px;border-radius:50%;background:#eaf7f0;fill:none;stroke:#16835c;stroke-linecap:round;stroke-linejoin:round;stroke-width:2.2}.tg-dubai-popup__actions{display:flex;align-items:center;flex-wrap:wrap;gap:12px;margin-top:22px}.tg-dubai-popup__cta{display:inline-flex;min-height:50px;align-items:center;justify-content:center;gap:10px;padding:0 22px;border-radius:12px;background:#e31e24;color:#fff!important;font-size:13px;font-weight:800;text-decoration:none;box-shadow:0 12px 24px rgba(227,30,36,.18);transition:background .2s ease,transform .2s ease}.tg-dubai-popup__cta:hover{background:#f3951e;transform:translateY(-2px)}.tg-dubai-popup__cta svg{width:18px;height:18px;fill:none;stroke:currentColor;stroke-linecap:round;stroke-linejoin:round;stroke-width:2}.tg-dubai-popup__later{min-height:48px;padding:0 9px;border:0;background:transparent;color:#68778d;font-size:13px;font-weight:700;cursor:pointer}.tg-dubai-popup__later:hover{color:#e31e24}.tg-dubai-popup :focus-visible{outline:3px solid rgba(243,149,30,.52);outline-offset:3px}body.tg-dubai-popup-lock{overflow:hidden}
        @media(max-width:767px){.tg-dubai-popup{align-items:center;padding:12px}.tg-dubai-popup__dialog{max-height:calc(100dvh - 24px);grid-template-columns:1fr;grid-template-rows:auto minmax(0,1fr);border-radius:22px}.tg-dubai-popup__visual{min-height:0;height:118px;padding:10px 16px 0}.tg-dubai-popup__visual::before{top:14px;left:14px;width:96px;height:96px;box-shadow:0 0 0 22px rgba(255,255,255,.04)}.tg-dubai-popup__visual img{width:118px;max-height:110px;margin-left:auto}.tg-dubai-popup__visual-copy{top:18px;right:132px;left:18px}.tg-dubai-popup__visual-copy small{font-size:10px}.tg-dubai-popup__visual-copy strong{margin-top:5px;font-size:17px}.tg-dubai-popup__content{justify-content:flex-start;overflow-y:auto;padding:16px 18px 14px}.tg-dubai-popup__close{position:absolute;top:10px;right:10px;width:36px;height:36px;border-radius:11px;background:rgba(255,255,255,.94)}.tg-dubai-popup__eyebrow{font-size:10px}.tg-dubai-popup h2{margin:7px 38px 0 0;font-size:22px}.tg-dubai-popup__copy{margin-top:7px;font-size:12.5px;line-height:1.45}.tg-dubai-popup__intakes{gap:6px;margin-top:10px}.tg-dubai-popup__intake{padding:5px 9px}.tg-dubai-popup__details{gap:5px;margin-top:10px}.tg-dubai-popup__details li{grid-template-columns:18px 1fr;gap:7px;font-size:12px;line-height:1.35}.tg-dubai-popup__details svg{width:17px;height:17px;padding:3px}.tg-dubai-popup__actions{display:grid;grid-template-columns:1fr auto;gap:6px;margin-top:12px}.tg-dubai-popup__cta{min-height:44px;padding:0 14px}.tg-dubai-popup__later{min-height:44px;padding:0 6px}}
        @media(max-width:767px) and (max-height:600px){.tg-dubai-popup__visual{display:none}.tg-dubai-popup__content{padding-top:18px}}
        @media(prefers-reduced-motion:reduce){.tg-dubai-popup,.tg-dubai-popup__dialog,.tg-dubai-popup__close,.tg-dubai-popup__cta{transition:none!important}}
    </style>

    <div class="tg-dubai-popup" id="tg-dubai-popup" aria-hidden="true">
        <button class="tg-dubai-popup__backdrop" type="button" data-dubai-popup-close aria-label="Close Dubai intake popup"></button>
        <section class="tg-dubai-popup__dialog" role="dialog" aria-modal="true" aria-labelledby="tg-dubai-popup-title" aria-describedby="tg-dubai-popup-copy" tabindex="-1">
            <div class="tg-dubai-popup__visual">
                <div class="tg-dubai-popup__visual-copy"><small>Study in Dubai</small><strong>{{ $cms['dubai_popup_visual_title'] ?? 'Build your global future in the heart of the UAE.' }}</strong></div>
                <img src="{{ asset($cms['dubai_popup_image'] ?? 'assets/dubai-landing/img/hero-2.png') }}" alt="{{ $cms['dubai_popup_image_alt'] ?? 'International student preparing to study in Dubai' }}" width="533" height="556">
            </div>
            <div class="tg-dubai-popup__content">
                <button class="tg-dubai-popup__close" type="button" data-dubai-popup-close aria-label="Close popup"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg></button>
                <span class="tg-dubai-popup__eyebrow">{{ $cms['dubai_popup_eyebrow'] ?? 'Dubai intake now open' }}</span>
                <h2 id="tg-dubai-popup-title">{{ $cms['dubai_popup_title'] ?? 'Your Dubai study journey starts here' }}</h2>
                <p class="tg-dubai-popup__copy" id="tg-dubai-popup-copy">{{ $cms['dubai_popup_copy'] ?? 'Explore career-focused degrees at reputed Dubai universities with free, personalised guidance from course selection through admission and visa preparation.' }}</p>
                <div class="tg-dubai-popup__intakes" aria-label="Available Dubai intakes"><span>Available intakes</span>@foreach($intakes as $intake)<span class="tg-dubai-popup__intake">{{ $intake }}</span>@endforeach</div>
                <ul class="tg-dubai-popup__details">
                    @foreach($highlights as $highlight)<li><svg viewBox="0 0 20 20" aria-hidden="true"><path d="m5 10 3 3 7-7"/></svg><span>{{ $highlight }}</span></li>@endforeach
                </ul>
                <div class="tg-dubai-popup__actions">
                    <a class="tg-dubai-popup__cta" href="{{ $popupCtaUrl }}" data-track-cta>{{ $cms['dubai_popup_cta_label'] ?? 'Explore Dubai intakes' }}<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
                    <button class="tg-dubai-popup__later" type="button" data-dubai-popup-close>{{ $cms['dubai_popup_close_label'] ?? 'Maybe later' }}</button>
                </div>
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const popup = document.getElementById('tg-dubai-popup');
            if (!popup) return;
            const dialog = popup.querySelector('[role="dialog"]');
            const closeButtons = Array.from(popup.querySelectorAll('[data-dubai-popup-close]'));
            const storageKey = 'tg-dubai-intake-popup-seen-v1';
            const previewRequested = new URLSearchParams(window.location.search).get('preview-dubai-popup') === '1';
            let lastFocused = null;
            const hasSeen = function () { try { return window.sessionStorage.getItem(storageKey) === '1'; } catch (error) { return false; } };
            const remember = function () { try { window.sessionStorage.setItem(storageKey, '1'); } catch (error) {} };
            function openPopup() { lastFocused = document.activeElement; popup.classList.add('is-open'); popup.setAttribute('aria-hidden', 'false'); document.body.classList.add('tg-dubai-popup-lock'); window.setTimeout(function () { dialog.focus(); }, 20); }
            function closePopup() { remember(); popup.classList.remove('is-open'); popup.setAttribute('aria-hidden', 'true'); document.body.classList.remove('tg-dubai-popup-lock'); if (lastFocused && typeof lastFocused.focus === 'function') lastFocused.focus(); }
            closeButtons.forEach(function (button) { button.addEventListener('click', closePopup); });
            popup.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') { closePopup(); return; }
                if (event.key !== 'Tab') return;
                const focusable = Array.from(dialog.querySelectorAll('a[href],button:not([disabled]),[tabindex]:not([tabindex="-1"])'));
                if (!focusable.length) return;
                const first = focusable[0]; const last = focusable[focusable.length - 1];
                if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
                else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
            });
            if (previewRequested || !hasSeen()) window.setTimeout(openPopup, previewRequested ? 0 : 1200);
        });
    </script>
@endif
