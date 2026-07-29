@extends('Template::layouts.master')

@section('content')
<style>
/* ══════════════════════════════════════════════════
   Video Series Wizard — FacelessReels 1:1 UI
   Light theme, purple accents
══════════════════════════════════════════════════ */
.vs-wizard {
    max-width: 480px;
    margin: 0 auto;
    padding: 0 4px 40px;
    color: #111827;
}

/* ── Progress bar ────────────────────────────────── */
.vs-progress {
    display: flex;
    gap: 5px;
    margin-bottom: 28px;
}
.vs-progress__pill {
    flex: 1;
    height: 8px;
    border-radius: 999px;
    background: #e5e7eb;
    transition: background .25s;
}
.vs-progress__pill.done,
.vs-progress__pill.active { background: #7c3aed; }

/* ── Step header ─────────────────────────────────── */
.vs-step__header { margin-bottom: 22px; }
.vs-step__header .header-row {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 8px;
}
.vs-step__header h3 {
    font-size: 1.45rem;
    font-weight: 700;
    color: #111827;
    margin: 0;
    line-height: 1.2;
}
.step-badge {
    display: inline-block;
    padding: 4px 13px;
    border-radius: 999px;
    font-size: .75rem;
    font-weight: 600;
    border: 1.5px solid #7c3aed;
    color: #7c3aed;
    white-space: nowrap;
}
.step-badge--opt {
    border-color: #d1d5db;
    color: #9ca3af;
    font-size: .72rem;
    padding: 3px 11px;
}
.vs-step__header p {
    font-size: .9rem;
    color: #6b7280;
    margin: 0;
}

/* ── Option cards (steps 1-3) ────────────────────── */
.vs-option-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
.vs-option-card {
    border: 1.5px solid #e5e7eb;
    border-radius: 12px;
    padding: 16px 14px;
    cursor: pointer;
    transition: all .18s;
    background: #fff;
    box-shadow: 0 1px 3px rgba(0,0,0,.06);
}
.vs-option-card:hover  { border-color: #a855f7; background: #faf5ff; }
.vs-option-card.selected { border-color: #7c3aed; background: #faf5ff; box-shadow: 0 0 0 3px rgba(124,58,237,.1); }
.vs-option-card .oc-title { font-weight: 600; font-size: .95rem; color: #111827; }
.vs-option-card .oc-desc  { font-size: .78rem; color: #6b7280; margin-top: 4px; }
.vs-option-card input[type=radio] { display: none; }

/* ── Art Style carousel (step 4) ─────────────────── */
.vs-art-carousel {
    display: flex;
    gap: 10px;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    -webkit-overflow-scrolling: touch;
    padding-bottom: 4px;
    scrollbar-width: none;
    margin: 0 -4px;
    padding-left: 4px;
    padding-right: 4px;
}
.vs-art-carousel::-webkit-scrollbar { display: none; }

.vs-art-card {
    flex: 0 0 calc(50% - 5px);
    scroll-snap-align: start;
    border-radius: 14px;
    overflow: hidden;
    cursor: pointer;
    position: relative;
    border: 2.5px solid transparent;
    transition: border-color .18s;
    background: #f3f4f6;
}
.vs-art-card.selected { border-color: #7c3aed; }
.vs-art-card img {
    width: 100%;
    aspect-ratio: 9 / 14;
    object-fit: cover;
    display: block;
}
.vs-art-card .ac-check {
    display: none;
    position: absolute;
    top: 8px;
    right: 8px;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: #7c3aed;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 14px;
    font-weight: 700;
    box-shadow: 0 2px 8px rgba(0,0,0,.25);
}
.vs-art-card.selected .ac-check { display: flex; }
.vs-art-card .ac-label {
    text-align: center;
    font-size: .85rem;
    font-weight: 500;
    color: #111827;
    padding: 8px 6px 6px;
    background: #fff;
}
.vs-art-card input[type=radio] { display: none; }

/* ── Caption style grid (step 5) ─────────────────── */
.vs-caption-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
.vs-caption-card {
    border: 1.5px solid #e5e7eb;
    border-radius: 10px;
    overflow: hidden;
    cursor: pointer;
    transition: border-color .18s;
    background: #fff;
    box-shadow: 0 1px 3px rgba(0,0,0,.06);
}
.vs-caption-card:hover   { border-color: #a855f7; }
.vs-caption-card.selected { border-color: #7c3aed; box-shadow: 0 0 0 3px rgba(124,58,237,.1); }
.vs-caption-card .cc-preview {
    width: 100%;
    aspect-ratio: 16 / 9;
    background: #1c1c2e;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}
.vs-caption-card .cc-label {
    font-size: .8rem;
    font-weight: 500;
    text-align: center;
    padding: 8px 6px;
    color: #374151;
}
.vs-caption-card input[type=radio] { display: none; }

/* Caption text previews */
.cap-bold-stroke   { font-size: 1.05rem; font-weight: 900; color: #fff; -webkit-text-stroke: 1.5px #000; letter-spacing: .02em; text-transform: uppercase; }
.cap-red-highlight { font-size: .85rem; font-weight: 700; background: #dc2626; color: #fff; padding: 2px 7px; border-radius: 3px; text-transform: uppercase; }
.cap-sleek         { font-weight: 300; letter-spacing: .25em; font-size: .78rem; color: #e5e7eb; text-transform: uppercase; }
.cap-karaoke       { color: #fbbf24; font-weight: 700; font-size: .9rem; text-transform: uppercase; }
.cap-majestic      { font-size: .95rem; font-weight: 700; letter-spacing: .12em; color: #e9d5ff; text-shadow: 0 0 10px #a855f7; text-transform: uppercase; }
.cap-beast         { font-style: italic; font-size: 1.1rem; font-weight: 900; color: #fb923c; text-transform: uppercase; }
.cap-elegant       { font-weight: 300; font-size: .82rem; color: #f3f4f6; border-bottom: 1px solid rgba(255,255,255,.35); letter-spacing: .2em; padding-bottom: 3px; text-transform: uppercase; }
.cap-pixel         { font-family: 'Courier New', monospace; font-size: .8rem; font-weight: 700; color: #4ade80; text-transform: uppercase; }
.cap-clarity       { font-size: .8rem; font-weight: 500; background: rgba(0,0,0,.65); color: #fff; padding: 4px 10px; border-radius: 4px; }

/* ── Effects rows (step 6) ──────────────────────── */
.vs-effect-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 18px 16px;
    border: 1.5px solid #e5e7eb;
    border-radius: 14px;
    background: #fff;
    margin-bottom: 10px;
    box-shadow: 0 1px 4px rgba(0,0,0,.07);
}
.vs-effect-row .er-info h5 { font-size: .95rem; font-weight: 600; color: #111827; margin: 0 0 4px; }
.vs-effect-row .er-info p  { font-size: .82rem; color: #6b7280; margin: 0; max-width: 260px; line-height: 1.4; }
.badge--new     { background: #ede9fe; color: #7c3aed; font-size: .65rem; font-weight: 700; padding: 2px 8px; border-radius: 4px; margin-left: 6px; vertical-align: middle; }
.badge--premium { background: #fef3c7; color: #d97706; font-size: .65rem; font-weight: 700; padding: 2px 8px; border-radius: 4px; margin-left: 6px; vertical-align: middle; }

/* ── Platform rows (step 7) ─────────────────────── */
.vs-platform-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px;
    border: 1.5px solid #e5e7eb;
    border-radius: 14px;
    background: #fff;
    margin-bottom: 10px;
    cursor: pointer;
    transition: border-color .18s, background .18s;
    box-shadow: 0 1px 4px rgba(0,0,0,.07);
}
.vs-platform-row.selected { border-color: #7c3aed; background: #faf5ff; }
.vs-platform-row .pr-left { display: flex; align-items: center; gap: 12px; }
.vs-platform-row .pr-icon { font-size: 1.4rem; width: 30px; text-align: center; }
.vs-platform-row .pr-name { font-weight: 600; color: #111827; font-size: .95rem; }
.vs-platform-row .pr-auto { font-size: .82rem; color: #9ca3af; margin-left: 6px; }
.vs-platform-row .pr-sub  { font-size: .78rem; color: #9ca3af; margin-top: 1px; }
.vs-platform-row .pr-badge {
    font-size: .72rem;
    border: 1px solid #e5e7eb;
    border-radius: 999px;
    padding: 4px 13px;
    color: #9ca3af;
    white-space: nowrap;
    flex-shrink: 0;
}
.vs-platform-row input[type=checkbox] { display: none; }

/* ── Form controls ──────────────────────────────── */
.vs-wizard .form-label { color: #374151; font-weight: 600; margin-bottom: 8px; font-size: .9rem; }
.vs-wizard .form-control,
.vs-wizard .form-select {
    border: 1.5px solid #e5e7eb;
    border-radius: 10px;
    padding: 12px 14px;
    font-size: .95rem;
    color: #111827;
    background: #fff;
    box-shadow: none;
}
.vs-wizard .form-control:focus,
.vs-wizard .form-select:focus {
    border-color: #7c3aed;
    box-shadow: 0 0 0 3px rgba(124,58,237,.1);
    outline: none;
}

/* Duration select with monetizable pill */
.vs-duration-wrap { position: relative; }
.vs-duration-wrap .form-select { padding-right: 40px; }
.vs-monetizable-pill {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: .75rem;
    font-weight: 600;
    border: 1.5px solid #e5e7eb;
    border-radius: 999px;
    padding: 3px 10px;
    color: #374151;
    margin-left: 8px;
}

/* Publish time row */
.vs-time-row {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}
.vs-time-row label { color: #374151; font-weight: 500; font-size: .9rem; white-space: nowrap; }
.vs-time-select {
    border: 1.5px solid #e5e7eb;
    border-radius: 10px;
    padding: 10px 14px;
    font-size: .95rem;
    color: #111827;
    background: #fff;
    min-width: 150px;
    cursor: pointer;
    appearance: auto;
}
.vs-time-local { font-size: .82rem; color: #9ca3af; }

/* Note box */
.vs-note {
    background: #f9fafb;
    border: 1.5px solid #e5e7eb;
    border-radius: 10px;
    padding: 13px 16px;
    font-size: .82rem;
    color: #6b7280;
    margin-top: 16px;
    line-height: 1.5;
}
.vs-note strong { color: #374151; }

/* ── Navigation buttons ─────────────────────────── */
.vs-nav { display: flex; gap: 12px; margin-top: 32px; padding-bottom: 8px; }
.vs-nav .btn-back {
    flex: 1;
    padding: 14px 10px;
    border-radius: 999px;
    border: 1.5px solid #d1d5db;
    background: #fff;
    color: #374151;
    font-weight: 600;
    cursor: pointer;
    font-size: .95rem;
    transition: all .18s;
}
.vs-nav .btn-back:hover { border-color: #9ca3af; background: #f9fafb; }
.vs-nav .btn-next {
    flex: 2;
    padding: 14px 10px;
    border-radius: 999px;
    border: none;
    background: #7c3aed;
    color: #fff;
    font-weight: 700;
    cursor: pointer;
    font-size: .95rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: background .18s;
}
.vs-nav .btn-next:hover { background: #6d28d9; }
.vs-nav .btn-next:disabled,
.vs-nav .btn-back:disabled { opacity: .4; cursor: not-allowed; }

/* ── Warning / error banners ────────────────────── */
.vs-warning {
    background: #fffbeb;
    border: 1.5px solid #fcd34d;
    border-radius: 12px;
    padding: 14px 16px;
    margin-bottom: 24px;
    font-size: .875rem;
    color: #92400e;
    line-height: 1.5;
}
.vs-warning a { color: #d97706; font-weight: 600; }
</style>

<div class="vs-wizard">
    @if(!$shotstackConfigured)
    <div class="vs-warning">
        <strong>⚠ Video rendering not configured.</strong>
        The Shotstack API key has not been set up. Videos will use AI scripts &amp; images but cannot be assembled into a final MP4 until the key is added.
        <a href="{{ route('admin.setting.openai') }}">Configure now →</a>
    </div>
    @endif

    <form id="vsWizard" method="POST" action="{{ route('user.video-series.store') }}">
        @csrf

        <!-- ─── Progress bar ────────────────────────── -->
        <div class="vs-progress">
            @for($i = 1; $i <= 8; $i++)
                <div class="vs-progress__pill {{ $i == 1 ? 'active' : '' }}" data-step="{{ $i }}"></div>
            @endfor
        </div>

        <!-- ══ STEP 1 — Topic & Niche ══ -->
        <div class="vs-step" id="step1">
            <div class="vs-step__header">
                <div class="header-row">
                    <h3>@lang('Topic &amp; Niche')</h3>
                    <span class="step-badge">Step 1 of 8</span>
                </div>
                <p>@lang('What is your video series about? Be specific for better AI results.')</p>
            </div>
            <div class="mb-3">
                <label class="form-label">@lang('Series Topic')</label>
                <textarea name="topic" class="form-control" rows="4"
                    placeholder="e.g. Productivity tips for remote workers, History of ancient civilisations, Daily motivational stories..." required></textarea>
            </div>
        </div>

        <!-- ══ STEP 2 — Content Style ══ -->
        <div class="vs-step" id="step2" style="display:none">
            <div class="vs-step__header">
                <div class="header-row">
                    <h3>@lang('Content Style')</h3>
                    <span class="step-badge">Step 2 of 8</span>
                </div>
                <p>@lang('Choose the type of content your videos will deliver.')</p>
            </div>
            <div class="vs-option-grid">
                @foreach([
                    ['educational',   '🎓', 'Educational',   'Teach concepts and share knowledge'],
                    ['storytelling',  '📖', 'Storytelling',  'Narrative arcs and engaging stories'],
                    ['entertainment', '🎭', 'Entertainment', 'Fun, relatable, and shareable content'],
                    ['motivational',  '🔥', 'Motivational',  'Inspire action and positive mindset'],
                ] as [$val, $icon, $label, $desc])
                <label class="vs-option-card {{ $val === 'educational' ? 'selected' : '' }}">
                    <input type="radio" name="content_style" value="{{ $val }}" {{ $val === 'educational' ? 'checked' : '' }}>
                    <div class="oc-title">{{ $icon }} {{ $label }}</div>
                    <div class="oc-desc">{{ $desc }}</div>
                </label>
                @endforeach
            </div>
        </div>

        <!-- ══ STEP 3 — Voice Tone ══ -->
        <div class="vs-step" id="step3" style="display:none">
            <div class="vs-step__header">
                <div class="header-row">
                    <h3>@lang('Voice Tone')</h3>
                    <span class="step-badge">Step 3 of 8</span>
                </div>
                <p>@lang('The AI narrator will match this tone for every episode.')</p>
            </div>
            <div class="vs-option-grid">
                @foreach([
                    ['energetic',    '⚡', 'Energetic',    'High energy, fast pace, punchy delivery'],
                    ['calm',         '🌊', 'Calm',         'Soothing, measured, thoughtful narration'],
                    ['professional', '💼', 'Professional', 'Authoritative, clear, trust-building'],
                    ['friendly',     '😊', 'Friendly',     'Warm, conversational, approachable'],
                ] as [$val, $icon, $label, $desc])
                <label class="vs-option-card {{ $val === 'calm' ? 'selected' : '' }}">
                    <input type="radio" name="voice_tone" value="{{ $val }}" {{ $val === 'calm' ? 'checked' : '' }}>
                    <div class="oc-title">{{ $icon }} {{ $label }}</div>
                    <div class="oc-desc">{{ $desc }}</div>
                </label>
                @endforeach
            </div>
        </div>

        <!-- ══ STEP 4 — Art Style (horizontal image carousel) ══ -->
        <div class="vs-step" id="step4" style="display:none">
            <div class="vs-step__header">
                <div class="header-row">
                    <h3>@lang('Art Style')</h3>
                    <span class="step-badge">Step 4 of 8</span>
                </div>
                <p>@lang('Choose the visual style for your video')</p>
            </div>

            {{-- Hidden radio tracks selection --}}
            <div class="vs-art-carousel" id="artCarousel">
                @php
                $artStyles = [
                    ['painting',       'Painting',       'https://images.unsplash.com/photo-1460661419201-fd4cecdf8a8b?w=300&h=420&fit=crop&q=80'],
                    ['dark_fantasy',   'Dark Fantasy',   'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?w=300&h=420&fit=crop&q=80'],
                    ['realism',        'Realism',        'https://images.unsplash.com/photo-1469474968028-56623f02e42e?w=300&h=420&fit=crop&q=80'],
                    ['fantastic',      'Fantastic',      'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=300&h=420&fit=crop&q=80'],
                    ['lego',           'Lego',           'https://images.unsplash.com/photo-1587654780291-39c9404d746b?w=300&h=420&fit=crop&q=80'],
                    ['polaroid',       'Polaroid',       'https://images.unsplash.com/photo-1541963463532-d68292c34b19?w=300&h=420&fit=crop&q=80'],
                    ['retro',          'Retro',          'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300&h=420&fit=crop&q=80'],
                    ['ghibli',         'Ghibli',         'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=300&h=420&fit=crop&q=80'],
                    ['anime',          'Anime',          'https://images.unsplash.com/photo-1617472600073-7dc99da70f1b?w=300&h=420&fit=crop&q=80'],
                    ['mythology',      'Mythology',      'https://images.unsplash.com/photo-1508214751196-bcfd4ca60f91?w=300&h=420&fit=crop&q=80'],
                    ['pixel_art',      'Pixel Art',      'https://images.unsplash.com/photo-1550745165-9bc0b252726f?w=300&h=420&fit=crop&q=80'],
                    ['modern_cartoon', 'Modern Cartoon', 'https://images.unsplash.com/photo-1609163587799-ecaff504b081?w=300&h=420&fit=crop&q=80'],
                    ['disney',         'Disney',         'https://images.unsplash.com/photo-1563340945-a7e14d64ab48?w=300&h=420&fit=crop&q=80'],
                ];
                @endphp
                @foreach($artStyles as [$slug, $label, $imgUrl])
                <div class="vs-art-card {{ $slug === 'painting' ? 'selected' : '' }}" data-value="{{ $slug }}">
                    <input type="radio" name="visual_style" value="{{ $slug }}" {{ $slug === 'painting' ? 'checked' : '' }} id="art_{{ $slug }}">
                    <img src="{{ $imgUrl }}"
                         alt="{{ $label }}"
                         loading="lazy"
                         onerror="this.style.background='#e5e7eb';this.removeAttribute('src')">
                    <div class="ac-check">✓</div>
                    <div class="ac-label">{{ $label }}</div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- ══ STEP 5 — Caption Style ══ -->
        <div class="vs-step" id="step5" style="display:none">
            <div class="vs-step__header">
                <div class="header-row">
                    <h3>@lang('Caption Style')</h3>
                    <span class="step-badge">Step 5 of 8</span>
                </div>
                <p>@lang('Choose how captions will appear in your video.')</p>
            </div>
            <div class="vs-caption-grid">
                @foreach([
                    ['bold_stroke',   '<span class="cap-bold-stroke">ATTIC</span>',                     'Bold Stroke'],
                    ['red_highlight', '<span class="cap-red-highlight">ATTIC BEAMS</span>',              'Red Highlight'],
                    ['sleek',         '<span class="cap-sleek">FIRST PAGE</span>',                       'Sleek'],
                    ['karaoke',       '<span class="cap-karaoke">FIRST PAGE</span>',                     'Karaoke'],
                    ['majestic',      '<span class="cap-majestic">IT ASKED</span>',                      'Majestic'],
                    ['beast',         '<span class="cap-beast">IT</span>',                               'Beast'],
                    ['elegant',       '<span class="cap-elegant">IT</span>',                             'Elegant'],
                    ['pixel',         '<span class="cap-pixel">IT</span>',                               'Pixel'],
                    ['clarity',       '<span class="cap-clarity">it</span>',                             'Clarity'],
                ] as [$val, $preview, $label])
                <label class="vs-caption-card {{ $val === 'elegant' ? 'selected' : '' }}">
                    <input type="radio" name="caption_style" value="{{ $val }}" {{ $val === 'elegant' ? 'checked' : '' }}>
                    <div class="cc-preview">{!! $preview !!}</div>
                    <div class="cc-label">{{ $label }}</div>
                </label>
                @endforeach
            </div>
        </div>

        <!-- ══ STEP 6 — Effects (Optional) ══ -->
        <div class="vs-step" id="step6" style="display:none">
            <div class="vs-step__header">
                <div class="header-row">
                    <h3>@lang('Effects')</h3>
                    <span class="step-badge">Step 6 of 8</span>
                    <span class="step-badge step-badge--opt">Optional</span>
                </div>
                <p>@lang('Add visual effects to make your videos more engaging and eye-catching.')</p>
            </div>

            <div class="vs-effect-row">
                <div class="er-info">
                    <h5>@lang('Glitch effect') <span class="badge--new">NEW</span></h5>
                    <p>@lang('Glitches the subject with chromatic distortion and eerie shake — perfect for horror, thrillers, and scary content.')</p>
                </div>
                <label class="switch m-0">
                    <input type="checkbox" class="toggle-switch" name="effects[]" value="glitch">
                    <span class="slider round"></span>
                </label>
            </div>

            <div class="vs-effect-row">
                <div class="er-info">
                    <h5>@lang('Animated hook') <span class="badge--premium">PREMIUM</span></h5>
                    <p>@lang('Generate a 5-second motion video for the first scene to hook viewers instantly.')</p>
                </div>
                <label class="switch m-0">
                    <input type="checkbox" class="toggle-switch" name="effects[]" value="animated_hook" disabled>
                    <span class="slider round"></span>
                </label>
            </div>
        </div>

        <!-- ══ STEP 7 — Automatic Publishing ══ -->
        <div class="vs-step" id="step7" style="display:none">
            <div class="vs-step__header">
                <div class="header-row">
                    <h3>@lang('Automatic Publishing')</h3>
                    <span class="step-badge">Step 7 of 8</span>
                </div>
                <p>@lang('Your videos will be published automatically to these platforms')</p>
            </div>

            @foreach([
                ['tiktok',    'fa-brands fa-tiktok',    '#000',     'TikTok',    5],
                ['instagram', 'fa-brands fa-instagram',  '#e1306c', 'Instagram', 2],
                ['youtube',   'fa-brands fa-youtube',    '#ff0000', 'YouTube',   6],
            ] as [$val, $icon, $color, $name, $platformId])
            @php $accounts = $connectedAccounts[$name] ?? collect(); @endphp
            <label class="vs-platform-row" data-platform="{{ $val }}">
                <input type="checkbox" name="platforms[]" value="{{ $val }}" {{ $accounts->isNotEmpty() ? 'checked' : '' }}>
                <div class="pr-left">
                    <i class="{{ $icon }} pr-icon" style="color:{{ $color }};"></i>
                    <div>
                        <div><span class="pr-name">{{ $name }}</span><span class="pr-auto">Auto-posting</span></div>
                        <div class="pr-sub">
                            @if($accounts->isNotEmpty()) {{ $accounts->pluck('profile_name')->join(', ') }}
                            @else @lang('After setup') @endif
                        </div>
                    </div>
                </div>
                <span class="pr-badge">{{ $accounts->isNotEmpty() ? '✓ Connected' : 'After setup' }}</span>
            </label>
            @endforeach

            <p style="font-size:.8rem;color:#9ca3af;text-align:center;margin-top:14px;">
                @lang("You'll connect your accounts right after your series is created.")
            </p>
        </div>

        <!-- ══ STEP 8 — Series Details ══ -->
        <div class="vs-step" id="step8" style="display:none">
            <div class="vs-step__header">
                <div class="header-row">
                    <h3>@lang('Series Details')</h3>
                    <span class="step-badge">Step 8 of 8</span>
                </div>
                <p>@lang('Finalize your series details and posting schedule')</p>
            </div>

            <div class="mb-4">
                <label class="form-label">@lang('Series Name')</label>
                <input type="text" name="name" class="form-control"
                       placeholder="e.g. Capture the Wave" required>
            </div>

            <div class="mb-4">
                <label class="form-label d-flex align-items-center gap-2">
                    @lang('Video Duration')
                    <span title="@lang('Duration affects TikTok monetisation eligibility')"
                          style="color:#9ca3af;cursor:help;font-size:.85rem;">ⓘ</span>
                </label>
                <select name="video_duration" class="form-control form-select">
                    <option value="15-30s">15–30 seconds</option>
                    <option value="30-60s">30–60 seconds</option>
                    <option value="60-70s" selected>60–70 seconds
                        <span class="vs-monetizable-pill">🎵 Monetizable</span>
                    </option>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label">@lang('Schedule')</label>
                <p style="font-size:.85rem;color:#6b7280;margin-bottom:12px;">@lang('Set when you want your videos to be published.')</p>
                <div class="vs-time-row">
                    <label>@lang('Publish time:')</label>
                    <select name="publish_time" class="vs-time-select">
                        @foreach(range(0, 23) as $h)
                            @foreach([0, 30] as $m)
                                @php
                                    $val24 = sprintf('%02d:%02d', $h, $m);
                                    $ampm  = $h < 12 ? 'AM' : 'PM';
                                    $h12   = $h % 12 === 0 ? 12 : $h % 12;
                                    $label = sprintf('%d:%02d %s', $h12, $m, $ampm);
                                @endphp
                                <option value="{{ $val24 }}" {{ $val24 === '12:00' ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        @endforeach
                    </select>
                    <span class="vs-time-local">@lang('(Your local time)')</span>
                </div>
                <div class="vs-note">
                    <strong>@lang('Note:')</strong>
                    @lang('Videos will be generated 6 hours before the scheduled publish time so you have time to review them.')
                </div>
            </div>
        </div>

        <!-- ─── Navigation ─────────────────────────── -->
        <div class="vs-nav">
            <button type="button" class="btn-back" id="btnBack" style="display:none">← @lang('Back')</button>
            <button type="button" class="btn-next" id="btnNext">@lang('Continue') →</button>
        </div>
    </form>
</div>
@endsection

@push('script')
<script>
(function ($) {
    'use strict';
    var currentStep = 1;
    var totalSteps  = 8;

    function updateUI() {
        for (var i = 1; i <= totalSteps; i++) {
            $('#step' + i).toggle(i === currentStep);
        }
        $('.vs-progress__pill').each(function () {
            var s = parseInt($(this).data('step'));
            $(this).removeClass('done active');
            if (s < currentStep)  $(this).addClass('done');
            if (s === currentStep) $(this).addClass('active');
        });
        $('#btnBack').toggle(currentStep > 1);
        if (currentStep === totalSteps) {
            $('#btnNext').html('<i class="fa-solid fa-film"></i> @lang("Create Series") →')
                         .attr('type', 'submit').off('click.wizard');
        } else {
            $('#btnNext').html('@lang("Continue") →').attr('type', 'button');
        }
    }

    // Steps 1–3: option card selection
    $(document).on('change', '.vs-option-card input[type=radio]', function () {
        $(this).closest('.vs-option-grid').find('.vs-option-card').removeClass('selected');
        $(this).closest('.vs-option-card').addClass('selected');
    });

    // Step 4: art style carousel
    $(document).on('click', '.vs-art-card', function () {
        var val = $(this).data('value');
        $('.vs-art-card').removeClass('selected');
        $(this).addClass('selected');
        $(this).find('input[type=radio]').prop('checked', true);
    });

    // Step 5: caption card selection
    $(document).on('change', '.vs-caption-card input[type=radio]', function () {
        $(this).closest('.vs-caption-grid').find('.vs-caption-card').removeClass('selected');
        $(this).closest('.vs-caption-card').addClass('selected');
    });

    // Step 7: platform row toggle
    $(document).on('change', '.vs-platform-row input[type=checkbox]', function () {
        $(this).closest('.vs-platform-row').toggleClass('selected', $(this).prop('checked'));
    });
    $('.vs-platform-row').each(function () {
        if ($(this).find('input[type=checkbox]').prop('checked')) $(this).addClass('selected');
    });

    $('#btnNext').on('click.wizard', function () {
        if (currentStep === 1 && !$('[name=topic]').val().trim()) {
            $('[name=topic]').focus(); return;
        }
        if (currentStep === 4 && !$('input[name=visual_style]:checked').length) {
            return; // must pick an art style
        }
        if (currentStep === 7 && !$('input[name="platforms[]"]:checked').length) {
            alert('@lang("Please select at least one platform.")'); return;
        }
        if (currentStep < totalSteps) { currentStep++; updateUI(); }
    });

    $('#btnBack').on('click', function () {
        if (currentStep > 1) { currentStep--; updateUI(); }
    });

    @if(!$shotstackConfigured)
    // Non-blocking warning — do not disable the form
    @endif

    updateUI();
})(jQuery);
</script>
@endpush
