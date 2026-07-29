@extends('Template::layouts.master')

@section('content')
<style>
    /* ── Video Series Wizard ─────────────────────────────── */
    .vs-wizard { max-width: 600px; margin: 0 auto; }

    /* Progress bar */
    .vs-progress { display: flex; gap: 8px; margin-bottom: 32px; }
    .vs-progress__pill {
        flex: 1; height: 6px; border-radius: 999px;
        background: rgba(255,255,255,0.12);
        transition: background .3s;
    }
    .vs-progress__pill.done  { background: #7c3aed; }
    .vs-progress__pill.active { background: #a855f7; }

    /* Step header */
    .vs-step__header { margin-bottom: 24px; }
    .vs-step__header .step-badge {
        display: inline-block; padding: 3px 12px; border-radius: 999px;
        font-size: .75rem; font-weight: 600; letter-spacing: .05em;
        border: 1.5px solid rgba(168,85,247,.5); color: #a855f7;
        margin-bottom: 8px;
    }
    .vs-step__header h3 { font-size: 1.5rem; font-weight: 700; margin: 0 0 6px; }
    .vs-step__header p  { font-size: .9rem; color: rgba(255,255,255,.55); margin: 0; }

    /* Cards for option selection */
    .vs-option-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .vs-option-card {
        border: 2px solid rgba(255,255,255,.1); border-radius: 12px;
        padding: 18px 16px; cursor: pointer; transition: all .2s;
        background: rgba(255,255,255,.04);
    }
    .vs-option-card:hover { border-color: rgba(168,85,247,.4); background: rgba(168,85,247,.08); }
    .vs-option-card.selected { border-color: #a855f7; background: rgba(168,85,247,.12); }
    .vs-option-card .oc-title { font-weight: 600; font-size: .95rem; }
    .vs-option-card .oc-desc  { font-size: .8rem; color: rgba(255,255,255,.5); margin-top: 4px; }
    .vs-option-card input[type=radio] { display: none; }

    /* Caption style grid */
    .vs-caption-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }
    .vs-caption-card {
        border: 2px solid rgba(255,255,255,.1); border-radius: 10px;
        overflow: hidden; cursor: pointer; transition: all .2s;
        background: rgba(255,255,255,.04);
    }
    .vs-caption-card:hover   { border-color: rgba(168,85,247,.4); }
    .vs-caption-card.selected { border-color: #a855f7; }
    .vs-caption-card .cc-preview {
        width: 100%; aspect-ratio: 9/5; background: #1a1a1a;
        display: flex; align-items: center; justify-content: center;
        font-size: 1rem; font-weight: 900; letter-spacing: -.01em;
        color: #fff; text-transform: uppercase;
    }
    .vs-caption-card .cc-label {
        font-size: .75rem; text-align: center; padding: 6px 4px;
        color: rgba(255,255,255,.65);
    }
    .vs-caption-card input[type=radio] { display: none; }

    /* Caption previews */
    .bold-stroke   { -webkit-text-stroke: 2px #fff; color: #000; font-size: 1.2rem; }
    .red-highlight { background: #dc2626; padding: 2px 8px; border-radius: 3px; font-size: .9rem; }
    .sleek-style   { font-weight: 300; letter-spacing: .2em; font-size: .85rem; }
    .karaoke-style { color: #facc15; font-size: 1rem; }
    .majestic-style{ font-size: 1.1rem; letter-spacing: .1em; text-shadow: 0 0 8px #a855f7; color: #e9d5ff; }
    .beast-style   { font-style: italic; font-size: 1.3rem; color: #f97316; }
    .elegant-style { font-weight: 300; font-size: .9rem; border-bottom: 1px solid rgba(255,255,255,.4); letter-spacing: .15em; }
    .pixel-style   { font-family: monospace; font-size: .85rem; color: #4ade80; }
    .clarity-style { font-size: .85rem; font-weight: 500; background: rgba(0,0,0,.6); padding: 3px 10px; border-radius: 4px; }

    /* Toggle switches for effects */
    .vs-effect-row {
        display: flex; align-items: center; justify-content: space-between;
        padding: 16px; border: 1.5px solid rgba(255,255,255,.08); border-radius: 12px;
        background: rgba(255,255,255,.04); margin-bottom: 10px;
    }
    .vs-effect-row .er-info h5 { font-size: .95rem; font-weight: 600; margin: 0 0 3px; }
    .vs-effect-row .er-info p  { font-size: .8rem; color: rgba(255,255,255,.5); margin: 0; }
    .badge--new     { background: rgba(168,85,247,.2); color: #a855f7; font-size: .65rem; padding: 1px 7px; border-radius: 4px; margin-left: 6px; vertical-align: middle; }
    .badge--premium { background: rgba(234,179,8,.2); color: #eab308; font-size: .65rem; padding: 1px 7px; border-radius: 4px; margin-left: 6px; vertical-align: middle; }

    /* Platform rows */
    .vs-platform-row {
        display: flex; align-items: center; justify-content: space-between;
        padding: 16px; border: 1.5px solid rgba(255,255,255,.08); border-radius: 12px;
        background: rgba(255,255,255,.04); margin-bottom: 10px;
        cursor: pointer; transition: border-color .2s;
    }
    .vs-platform-row.selected { border-color: #a855f7; background: rgba(168,85,247,.08); }
    .vs-platform-row .pr-left { display: flex; align-items: center; gap: 12px; }
    .vs-platform-row .pr-name { font-weight: 600; }
    .vs-platform-row .pr-sub  { font-size: .78rem; color: rgba(255,255,255,.5); }
    .vs-platform-row .pr-badge { font-size: .72rem; border: 1px solid rgba(255,255,255,.2); border-radius: 999px; padding: 2px 10px; color: rgba(255,255,255,.5); }
    .vs-platform-row input[type=checkbox] { display: none; }

    /* Navigation buttons */
    .vs-nav { display: flex; gap: 12px; margin-top: 32px; }
    .vs-nav .btn-back {
        flex: 1; padding: 14px; border-radius: 12px; border: 1.5px solid rgba(255,255,255,.2);
        background: transparent; color: #fff; font-weight: 600; cursor: pointer; font-size: .95rem; transition: all .2s;
    }
    .vs-nav .btn-back:hover { background: rgba(255,255,255,.06); }
    .vs-nav .btn-next {
        flex: 2; padding: 14px; border-radius: 12px; border: none;
        background: linear-gradient(135deg, #7c3aed, #a855f7);
        color: #fff; font-weight: 700; cursor: pointer; font-size: .95rem;
        display: flex; align-items: center; justify-content: center; gap: 8px;
        transition: opacity .2s;
    }
    .vs-nav .btn-next:hover { opacity: .9; }

    /* Warning banner */
    .vs-warning {
        background: rgba(234,179,8,.1); border: 1.5px solid rgba(234,179,8,.3);
        border-radius: 10px; padding: 14px 16px; margin-bottom: 24px;
        font-size: .85rem; color: #fde047;
    }
    .vs-warning a { color: #facc15; font-weight: 600; }

    /* Blocking error banner (Shotstack not configured) */
    .vs-error-block {
        background: rgba(239,68,68,.1); border: 1.5px solid rgba(239,68,68,.4);
        border-radius: 10px; padding: 16px 18px; margin-bottom: 24px;
        font-size: .875rem; color: #fca5a5;
    }
    .vs-error-block strong { color: #f87171; }
    .vs-error-block a { color: #fb923c; font-weight: 600; }
    .vs-error-block .veb-title { font-size: 1rem; font-weight: 700; color: #f87171; margin-bottom: 6px; }
    .vs-error-block ul { margin: 8px 0 0 0; padding-left: 1.2em; }
    .vs-error-block ul li { margin-bottom: 3px; }
</style>

<div class="vs-wizard">
    @if(!$shotstackConfigured)
    <div class="vs-error-block" id="vsBlockerBanner">
        <div class="veb-title">🚫 Video Series Unavailable</div>
        <p>The <strong>Shotstack API key</strong> has not been configured by the admin.
        Without it, the AI pipeline cannot produce a playable video — and <em>no AI credits will be spent</em> until this is resolved.</p>
        <ul>
            <li>Ask your administrator to add the Shotstack key at
                <a href="{{ route('admin.setting.openai') }}">Admin → Settings → AI Settings</a>.</li>
            <li>Once the key is saved, return here to create your series.</li>
        </ul>
        <p style="margin-top:8px;font-size:.8rem;color:rgba(255,255,255,.45);">
            The form below is disabled until Shotstack is configured.
        </p>
    </div>
    @endif

    <form id="vsWizard" method="POST" action="{{ route('user.video-series.store') }}">
        @csrf

        <!-- ─── Progress bar ──────────────────────────────── -->
        <div class="vs-progress" id="vsProgress">
            @for($i = 1; $i <= 8; $i++)
                <div class="vs-progress__pill {{ $i == 1 ? 'active' : '' }}" data-step="{{ $i }}"></div>
            @endfor
        </div>

        <!-- ══════════════ STEP 1 — Topic ══════════════ -->
        <div class="vs-step" id="step1">
            <div class="vs-step__header">
                <span class="step-badge">Step 1 of 8</span>
                <h3>@lang('Topic & Niche')</h3>
                <p>@lang("What is your video series about? Be specific for better AI results.")</p>
            </div>
            <div class="mb-3">
                <label class="form-label">@lang('Series Topic')</label>
                <textarea name="topic" class="form-control" rows="3" placeholder="e.g. Productivity tips for remote workers, History of ancient civilisations, Daily motivational stories..." required></textarea>
            </div>
        </div>

        <!-- ══════════════ STEP 2 — Content Style ══════════════ -->
        <div class="vs-step" id="step2" style="display:none">
            <div class="vs-step__header">
                <span class="step-badge">Step 2 of 8</span>
                <h3>@lang('Content Style')</h3>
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

        <!-- ══════════════ STEP 3 — Voice Tone ══════════════ -->
        <div class="vs-step" id="step3" style="display:none">
            <div class="vs-step__header">
                <span class="step-badge">Step 3 of 8</span>
                <h3>@lang('Voice Tone')</h3>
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

        <!-- ══════════════ STEP 4 — Visual Style ══════════════ -->
        <div class="vs-step" id="step4" style="display:none">
            <div class="vs-step__header">
                <span class="step-badge">Step 4 of 8</span>
                <h3>@lang('Visual Style')</h3>
                <p>@lang('AI will generate background images in this style for every episode.')</p>
            </div>
            <div class="vs-option-grid">
                @foreach([
                    ['cinematic', '🎬', 'Cinematic',  'Dramatic film stills, moody lighting'],
                    ['minimal',   '⬜', 'Minimal',    'Clean, spacious, simple compositions'],
                    ['bold',      '🎨', 'Bold',       'Vibrant colours, high contrast graphics'],
                    ['nature',    '🌿', 'Nature',     'Natural scenery, golden hour landscapes'],
                ] as [$val, $icon, $label, $desc])
                <label class="vs-option-card {{ $val === 'cinematic' ? 'selected' : '' }}">
                    <input type="radio" name="visual_style" value="{{ $val }}" {{ $val === 'cinematic' ? 'checked' : '' }}>
                    <div class="oc-title">{{ $icon }} {{ $label }}</div>
                    <div class="oc-desc">{{ $desc }}</div>
                </label>
                @endforeach
            </div>
        </div>

        <!-- ══════════════ STEP 5 — Caption Style ══════════════ -->
        <div class="vs-step" id="step5" style="display:none">
            <div class="vs-step__header">
                <span class="step-badge">Step 5 of 8</span>
                <h3>@lang('Caption Style')</h3>
                <p>@lang('Choose how captions will appear in your video.')</p>
            </div>
            <div class="vs-caption-grid">
                @foreach([
                    ['bold_stroke',   '<span class="bold-stroke">TITLE</span>',            'Bold Stroke'],
                    ['red_highlight', '<span class="red-highlight">TITLE</span>',           'Red Highlight'],
                    ['sleek',         '<span class="sleek-style">FIRST PAGE</span>',        'Sleek'],
                    ['karaoke',       '<span class="karaoke-style">FIRST PAGE</span>',      'Karaoke'],
                    ['majestic',      '<span class="majestic-style">IT ASKED</span>',       'Majestic'],
                    ['beast',         '<span class="beast-style">IT</span>',                'Beast'],
                    ['elegant',       '<span class="elegant-style">IT</span>',              'Elegant'],
                    ['pixel',         '<span class="pixel-style">IT</span>',                'Pixel'],
                    ['clarity',       '<span class="clarity-style">it</span>',              'Clarity'],
                ] as [$val, $preview, $label])
                <label class="vs-caption-card {{ $val === 'elegant' ? 'selected' : '' }}">
                    <input type="radio" name="caption_style" value="{{ $val }}" {{ $val === 'elegant' ? 'checked' : '' }}>
                    <div class="cc-preview">{!! $preview !!}</div>
                    <div class="cc-label">{{ $label }}</div>
                </label>
                @endforeach
            </div>
        </div>

        <!-- ══════════════ STEP 6 — Effects ══════════════ -->
        <div class="vs-step" id="step6" style="display:none">
            <div class="vs-step__header">
                <span class="step-badge">Step 6 of 8 <span style="font-size:.7rem;color:rgba(255,255,255,.4);margin-left:6px;">Optional</span></span>
                <h3>@lang('Effects')</h3>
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

        <!-- ══════════════ STEP 7 — Auto Publishing ══════════════ -->
        <div class="vs-step" id="step7" style="display:none">
            <div class="vs-step__header">
                <span class="step-badge">Step 7 of 8</span>
                <h3>@lang('Automatic Publishing')</h3>
                <p>@lang('Your videos will be published automatically to these platforms.')</p>
            </div>

            @foreach([
                ['tiktok',    'fa-brands fa-tiktok',   '#fff',     'TikTok',    5],
                ['instagram', 'fa-brands fa-instagram', '#e1306c', 'Instagram', 2],
                ['youtube',   'fa-brands fa-youtube',   '#ff0000', 'YouTube',   6],
            ] as [$val, $icon, $color, $name, $platformId])
            @php
                $accounts = $connectedAccounts[$name] ?? collect();
            @endphp
            <label class="vs-platform-row {{ $accounts->isNotEmpty() ? '' : '' }}" data-platform="{{ $val }}">
                <input type="checkbox" name="platforms[]" value="{{ $val }}" {{ $accounts->isNotEmpty() ? 'checked' : '' }}>
                <div class="pr-left">
                    <i class="{{ $icon }}" style="color:{{ $color }};font-size:1.4rem;width:28px;text-align:center;"></i>
                    <div>
                        <div class="pr-name">{{ $name }} &nbsp;<span style="font-size:.8rem;color:rgba(255,255,255,.4);">Auto-posting</span></div>
                        <div class="pr-sub">
                            @if($accounts->isNotEmpty())
                                {{ $accounts->pluck('profile_name')->join(', ') }}
                            @else
                                @lang('After setup')
                            @endif
                        </div>
                    </div>
                </div>
                <span class="pr-badge">{{ $accounts->isNotEmpty() ? '✓ Connected' : 'After setup' }}</span>
            </label>
            @endforeach

            <p style="font-size:.8rem;color:rgba(255,255,255,.4);margin-top:12px;">
                @lang("You'll connect your accounts right after your series is created.")
            </p>
        </div>

        <!-- ══════════════ STEP 8 — Series Details ══════════════ -->
        <div class="vs-step" id="step8" style="display:none">
            <div class="vs-step__header">
                <span class="step-badge">Step 8 of 8</span>
                <h3>@lang('Series Details')</h3>
                <p>@lang('Finalise your series details and posting schedule.')</p>
            </div>

            <div class="mb-4">
                <label class="form-label">@lang('Series Name')</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. Capture the Wave" required>
            </div>

            <div class="mb-4">
                <label class="form-label d-flex align-items-center gap-2">
                    @lang('Video Duration')
                    <span title="Duration affects TikTok monetisation eligibility" style="color:rgba(255,255,255,.4);cursor:help;">ⓘ</span>
                </label>
                <select name="video_duration" class="form-control form-select">
                    <option value="15-30s">15–30 seconds</option>
                    <option value="30-60s">30–60 seconds</option>
                    <option value="60-70s" selected>60–70 seconds &nbsp;
                        <i class="fa-brands fa-tiktok"></i> Monetizable</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label">@lang('Schedule')</label>
                <p style="font-size:.85rem;color:rgba(255,255,255,.5);">@lang('Set when you want your videos to be published.')</p>
                <div class="d-flex align-items-center gap-3">
                    <label>@lang('Publish time:')</label>
                    <input type="time" name="publish_time" class="form-control" value="12:00" style="max-width:160px;">
                    <span style="font-size:.8rem;color:rgba(255,255,255,.4);">@lang('(Your local time)')</span>
                </div>
                <div style="background:rgba(255,255,255,.06);border-radius:8px;padding:12px 14px;margin-top:12px;font-size:.82rem;color:rgba(255,255,255,.55);">
                    <strong style="color:rgba(255,255,255,.75);">@lang('Note:')</strong>
                    @lang('Videos will be generated 6 hours before the scheduled publish time so you have time to review them.')
                </div>
            </div>
        </div>

        <!-- ─── Nav buttons ────────────────────────────── -->
        <div class="vs-nav" id="vsNav">
            <button type="button" class="btn-back" id="btnBack">← @lang('Back')</button>
            <button type="button" class="btn-next" id="btnNext">@lang('Continue') →</button>
        </div>
    </form>
</div>
@endsection

@push('script')
<script>
(function($) {
    'use strict';
    var currentStep = 1;
    var totalSteps  = 8;

    function updateUI() {
        // Show/hide steps
        for (var i = 1; i <= totalSteps; i++) {
            $('#step' + i).toggle(i === currentStep);
        }
        // Progress pills
        $('.vs-progress__pill').each(function() {
            var s = parseInt($(this).data('step'));
            $(this).removeClass('done active');
            if (s < currentStep)  $(this).addClass('done');
            if (s === currentStep) $(this).addClass('active');
        });
        // Back button
        $('#btnBack').toggle(currentStep > 1);
        // Next vs Submit
        if (currentStep === totalSteps) {
            $('#btnNext').html('<i class="fa-solid fa-film"></i> @lang("Create Series")');
            $('#btnNext').attr('type', 'submit').off('click.wizard');
        } else {
            $('#btnNext').html('@lang("Continue") →').attr('type', 'button');
        }
    }

    // Option card selection
    $(document).on('change', '.vs-option-card input[type=radio]', function() {
        $(this).closest('.vs-option-grid').find('.vs-option-card').removeClass('selected');
        $(this).closest('.vs-option-card').addClass('selected');
    });
    // Caption card selection
    $(document).on('change', '.vs-caption-card input[type=radio]', function() {
        $(this).closest('.vs-caption-grid').find('.vs-caption-card').removeClass('selected');
        $(this).closest('.vs-caption-card').addClass('selected');
    });
    // Platform checkbox — bind to change (not click on label) to avoid double-toggle
    $(document).on('change', '.vs-platform-row input[type=checkbox]', function() {
        $(this).closest('.vs-platform-row').toggleClass('selected', $(this).prop('checked'));
    });
    // Init platform state
    $('.vs-platform-row').each(function() {
        if ($(this).find('input[type=checkbox]').prop('checked')) {
            $(this).addClass('selected');
        }
    });

    $('#btnNext').on('click.wizard', function() {
        // Validate step 1 topic
        if (currentStep === 1 && !$('[name=topic]').val().trim()) {
            $('[name=topic]').focus();
            return;
        }
        // Step 7: at least one platform
        if (currentStep === 7 && $('input[name="platforms[]"]:checked').length === 0) {
            alert('@lang("Please select at least one platform.")');
            return;
        }
        if (currentStep < totalSteps) {
            currentStep++;
            updateUI();
        }
    });

    $('#btnBack').on('click', function() {
        if (currentStep > 1) { currentStep--; updateUI(); }
    });

    // Block form submission if Shotstack is not configured
    @if(!$shotstackConfigured)
    // Disable all interactive form controls
    $('#vsWizard input, #vsWizard select, #vsWizard textarea').prop('disabled', true);
    $('#btnNext').prop('disabled', true).css({'opacity': '0.35', 'cursor': 'not-allowed', 'pointer-events': 'none'});
    $('#btnBack').prop('disabled', true).css({'opacity': '0.35', 'cursor': 'not-allowed', 'pointer-events': 'none'});
    // Prevent accidental form submission
    $('#vsWizard').on('submit', function(e) { e.preventDefault(); return false; });
    @endif

    updateUI();
})(jQuery);
</script>
@endpush
