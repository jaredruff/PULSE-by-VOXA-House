@extends('admin.layouts.app')
@section('panel')
<div class="row gy-4 mb-none-30">

    <div class="col-xxl-3 col-xl-3 col-lg-12">
        @include('admin.components.navigate_sidebar')
    </div>

    <div class="col-xxl-9 col-xl-9 col-lg-12 mb-30">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">@lang('Frontend Themes')</h5>
            <a href="{{ route('admin.setting.theme.create') }}" class="btn btn--primary btn-sm">
                <i class="fa-solid fa-plus me-1"></i> @lang('Add Theme')
            </a>
        </div>

        <div class="row gy-4">
            @forelse ($themes as $theme)
            <div class="col-xxl-4 col-xl-6 col-md-6">
                <div class="card p-0 radius--base br--solid theme-card position-relative overflow-hidden">

                    @if ($activeSlug === $theme->slug)
                        <div class="theme-active-badge">
                            <i class="fa-solid fa-circle-check me-1"></i>@lang('Active')
                        </div>
                    @endif

                    {{-- Preview image area --}}
                    <div class="theme-preview-strip">
                        @php $imgs = $theme->previewImages(); @endphp
                        @if (count($imgs) > 0)
                            <img src="{{ $theme->previewUrl($imgs[0]) }}"
                                 alt="{{ $theme->name }}"
                                 class="theme-preview-main"
                                 loading="lazy">
                            @if (count($imgs) > 1)
                                <div class="theme-preview-thumbs">
                                    @foreach (array_slice($imgs, 1) as $img)
                                        <img src="{{ $theme->previewUrl($img) }}"
                                             alt=""
                                             class="theme-preview-thumb"
                                             loading="lazy">
                                    @endforeach
                                </div>
                            @endif
                        @else
                            <div class="theme-preview-placeholder d-flex align-items-center justify-content-center">
                                <i class="fa-solid fa-palette fa-3x"></i>
                            </div>
                        @endif
                    </div>

                    {{-- Card body --}}
                    <div class="p-16">
                        <div class="d-flex align-items-start justify-content-between mb-2 gap-2">
                            <h6 class="mb-0 fw-semibold">{{ $theme->name }}</h6>
                            <div class="d-flex flex-column align-items-end gap-1">
                                <span class="theme-slug-badge">{{ $theme->slug }}</span>
                                @if ($presetReady[$theme->slug] ?? false)
                                    <span class="theme-preset-badge theme-preset-ready">
                                        <i class="fa-solid fa-circle-check fa-xs me-1"></i>Preset Ready
                                    </span>
                                @else
                                    <span class="theme-preset-badge theme-preset-missing">
                                        <i class="fa-solid fa-clock fa-xs me-1"></i>No Preset Yet
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if ($theme->sample_url)
                            <a href="{{ $theme->sample_url }}" target="_blank" rel="noopener"
                               class="theme-sample-link d-flex align-items-center gap-1 mb-2">
                                <i class="fa-solid fa-arrow-up-right-from-square fa-xs"></i>
                                <small>@lang('Sample URL')</small>
                            </a>
                        @endif

                        @if ($theme->import_notes)
                            <div class="theme-notes mb-3">
                                <small class="d-block mb-1" style="color:#888;">@lang('Import Notes')</small>
                                <p class="theme-notes-text mb-0"
                                   data-full="{{ $theme->import_notes }}"
                                   data-short="{{ Str::limit($theme->import_notes, 100) }}">
                                    {{ Str::limit($theme->import_notes, 100) }}
                                </p>
                                @if (mb_strlen($theme->import_notes) > 100)
                                    <button class="theme-notes-expand">@lang('Show more')</button>
                                @endif
                            </div>
                        @endif

                        <div class="d-flex align-items-center gap-2 flex-wrap mt-3">
                            @if ($activeSlug !== $theme->slug)
                                <form action="{{ route('admin.setting.theme.activate', $theme->id) }}" method="POST" class="mb-0">
                                    @csrf
                                    <button type="submit" class="btn btn--primary btn-sm">
                                        <i class="fa-solid fa-circle-check me-1"></i>@lang('Activate')
                                    </button>
                                </form>
                            @endif

                            <a href="{{ route('admin.setting.theme.edit', $theme->id) }}"
                               class="btn btn--secondary btn-sm">
                                <i class="fa-solid fa-pen-to-square me-1"></i>@lang('Edit')
                            </a>

                            @if (!$theme->is_system && $activeSlug !== $theme->slug)
                                <form action="{{ route('admin.setting.theme.delete', $theme->id) }}"
                                      method="POST"
                                      class="mb-0 deleteForm">
                                    @csrf
                                    <button type="submit"
                                            class="btn btn--danger btn-sm confirmationBtn"
                                            data-question="@lang('Delete this theme? This cannot be undone.')">
                                        <i class="fa-solid fa-trash me-1"></i>@lang('Delete')
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
            @empty
                <div class="col-12">
                    <div class="card p-30 text-center">
                        <i class="fa-solid fa-palette fa-2x mb-2" style="color:#B89A68; opacity:.5;"></i>
                        <p class="mb-0 text--muted">@lang('No themes registered yet. Add one to get started.')</p>
                    </div>
                </div>
            @endforelse
        </div>

    </div>
</div>
@endsection

@push('style')
<style>
/* ── Theme card wrapper ───────────────────────────────── */
.theme-card {
    transition: box-shadow .2s;
    background: #141414 !important;
    border-color: #2a2a2a !important;
}
.theme-card:hover {
    box-shadow: 0 0 0 2px #B89A68 !important;
}

/* ── Active badge ─────────────────────────────────────── */
.theme-active-badge {
    position: absolute;
    top: 10px; right: 10px;
    background: #B89A68;
    color: #0a0a0a;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 20px;
    z-index: 2;
    letter-spacing: .03em;
    pointer-events: none;
}

/* ── Preview strip ────────────────────────────────────── */
.theme-preview-strip {
    background: #0d0d0d;
    min-height: 150px;
}
.theme-preview-main {
    width: 100%;
    height: 150px;
    object-fit: cover;
    display: block;
}
.theme-preview-placeholder {
    height: 150px;
    color: #B89A68;
    opacity: .35;
}
.theme-preview-thumbs {
    display: flex;
    gap: 4px;
    padding: 5px 7px;
    overflow-x: auto;
    background: #0a0a0a;
}
.theme-preview-thumbs::-webkit-scrollbar { height: 3px; }
.theme-preview-thumbs::-webkit-scrollbar-thumb { background: #B89A68; border-radius: 2px; }
.theme-preview-thumb {
    width: 84px;
    height: 52px;
    object-fit: cover;
    border-radius: 3px;
    flex-shrink: 0;
    border: 1px solid #2a2a2a;
    transition: border-color .15s, transform .15s;
    cursor: pointer;
}
.theme-preview-thumb:hover {
    border-color: #B89A68;
    transform: scale(1.04);
}

/* ── Preset-status badge ──────────────────────────────── */
.theme-preset-badge {
    font-size: 10px;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 20px;
    letter-spacing: .02em;
    white-space: nowrap;
}
.theme-preset-ready {
    background: rgba(40,199,111,.15);
    color: #28c76f;
    border: 1px solid rgba(40,199,111,.3);
}
.theme-preset-missing {
    background: rgba(255,159,67,.12);
    color: #ff9f43;
    border: 1px solid rgba(255,159,67,.28);
}

/* ── Slug badge ───────────────────────────────────────── */
.theme-slug-badge {
    background: #1c1c1c;
    color: #B89A68;
    font-size: 10px;
    font-family: monospace;
    border: 1px solid #2e2e2e;
    border-radius: 4px;
    padding: 2px 7px;
    white-space: nowrap;
    flex-shrink: 0;
}

/* ── Sample URL ───────────────────────────────────────── */
.theme-sample-link {
    color: #B89A68;
    font-size: 12px;
    text-decoration: none;
}
.theme-sample-link:hover { color: #cca97a; text-decoration: underline; }

/* ── Import notes ─────────────────────────────────────── */
.theme-notes {
    background: #0d0d0d;
    border-radius: 6px;
    padding: 8px 10px;
    border: 1px solid #222;
}
.theme-notes-text {
    font-size: 12px;
    color: #999;
    line-height: 1.55;
    white-space: pre-wrap;
    word-break: break-word;
}
.theme-notes-expand {
    background: none;
    border: none;
    padding: 0;
    font-size: 11px;
    color: #B89A68;
    cursor: pointer;
    margin-top: 3px;
}
.theme-notes-expand:hover { text-decoration: underline; }
</style>
@endpush

@push('script')
<script>
document.querySelectorAll('.theme-notes-expand').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var p = this.previousElementSibling;
        if (this.dataset.expanded) {
            p.textContent = p.dataset.short;
            this.textContent = '@lang('Show more')';
            delete this.dataset.expanded;
        } else {
            p.textContent = p.dataset.full;
            this.textContent = '@lang('Show less')';
            this.dataset.expanded = '1';
        }
    });
});
</script>
@endpush
