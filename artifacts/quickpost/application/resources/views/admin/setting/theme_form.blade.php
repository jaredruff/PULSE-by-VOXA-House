@extends('admin.layouts.app')
@section('panel')
<div class="row gy-4 mb-none-30">

    <div class="col-xxl-3 col-xl-3 col-lg-12">
        @include('admin.components.navigate_sidebar')
    </div>

    <div class="col-xxl-9 col-xl-9 col-lg-12 mb-30">
        @php $isEdit = isset($theme); @endphp

        <div class="card p-16 radius--base br--solid bg--white">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0">{{ $isEdit ? __('Edit Theme') : __('Add Theme') }}</h5>
                <a href="{{ route('admin.setting.theme.index') }}" class="btn btn--secondary btn-sm">
                    <i class="fa-solid fa-arrow-left me-1"></i>@lang('Back')
                </a>
            </div>

            <form action="{{ $isEdit ? route('admin.setting.theme.update', $theme->id) : route('admin.setting.theme.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                <div class="row gy-3">

                    {{-- Display Name --}}
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">@lang('Display Name') <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $theme->name ?? '') }}"
                                   placeholder="e.g. Corporate Light"
                                   maxlength="100"
                                   required>
                            @error('name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- Slug --}}
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">
                                @lang('Slug') <span class="text-danger">{{ $isEdit ? '' : '*' }}</span>
                            </label>
                            @if ($isEdit)
                                <input type="text" class="form-control" value="{{ $theme->slug }}" disabled>
                                <small class="text--muted d-block mt-1">
                                    @lang('Slug is locked after creation — it maps to') <code>presets/{{ $theme->slug }}/</code>
                                </small>
                            @else
                                <input type="text"
                                       name="slug"
                                       id="slugInput"
                                       class="form-control @error('slug') is-invalid @enderror"
                                       value="{{ old('slug') }}"
                                       placeholder="e.g. corporate-light"
                                       maxlength="100"
                                       pattern="[a-zA-Z0-9_\-]+"
                                       title="Letters, numbers, hyphens and underscores only"
                                       required>
                                @error('slug')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                                <small class="text--muted d-block mt-1">
                                    @lang('Letters, numbers, hyphens, underscores only. Must match the folder name in') <code>resources/views/presets/</code>
                                </small>
                            @endif
                        </div>
                    </div>

                    {{-- Sample URL --}}
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">@lang('Sample URL')</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-link"></i></span>
                                <input type="url"
                                       name="sample_url"
                                       class="form-control @error('sample_url') is-invalid @enderror"
                                       value="{{ old('sample_url', $theme->sample_url ?? '') }}"
                                       placeholder="https://demo.example.com">
                                @error('sample_url')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <small class="text--muted">@lang('Optional link to a live demo of this theme')</small>
                        </div>
                    </div>

                    {{-- Import Notes --}}
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fa-solid fa-note-sticky me-1" style="color:#B89A68;"></i>
                                @lang('Import Notes / Instructions')
                            </label>
                            <textarea name="import_notes"
                                      class="form-control theme-notes-textarea @error('import_notes') is-invalid @enderror"
                                      rows="7"
                                      placeholder="{{ __('Describe what should be preserved when applying this theme, for example:') . chr(10) . chr(10) . '• ' . __('Keep the current subscription table layout and feature card grid') . chr(10) . '• ' . __('The hero section and header nav can change') . chr(10) . '• ' . __('Maintain the dark color palette — #0a0a0a background, gold accents') }}">{{ old('import_notes', $theme->import_notes ?? '') }}</textarea>
                            @error('import_notes')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                            <small class="text--muted">
                                @lang('Plain-text instructions — what UI elements or styles to keep when switching to this theme.')
                            </small>
                        </div>
                    </div>

                    {{-- Existing images (edit mode) --}}
                    @if ($isEdit && count($theme->previewImages()) > 0)
                        <div class="col-md-12">
                            <label class="form-label">@lang('Current Preview Images')</label>
                            <div id="existingImages" class="d-flex flex-wrap gap-3">
                                @foreach ($theme->previewImages() as $index => $img)
                                    <div class="theme-img-wrap" data-wrap="{{ $index }}">
                                        <img src="{{ $theme->previewUrl($img) }}"
                                             alt=""
                                             class="theme-img-thumb"
                                             loading="lazy">
                                        <button type="button"
                                                class="theme-img-remove"
                                                data-theme="{{ $theme->id }}"
                                                data-filename="{{ $img }}"
                                                data-wrap="{{ $index }}"
                                                title="@lang('Remove image')">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- New preview image upload --}}
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">
                                {{ $isEdit ? __('Add More Preview Images') : __('Preview Images') }}
                            </label>
                            <input type="file"
                                   name="preview_images[]"
                                   id="previewImagesInput"
                                   class="form-control @error('preview_images') is-invalid @enderror @error('preview_images.*') is-invalid @enderror"
                                   accept=".jpg,.jpeg,.png,.webp"
                                   multiple>
                            @error('preview_images')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                            @error('preview_images.*')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                            <small class="text--muted">
                                @lang('PNG, JPG, or WebP — max 5 MB each — multiple files allowed.')
                                @lang('Upload screenshots of different pages or features to preview the theme.')
                            </small>
                            <div id="newPreviewThumbs" class="d-flex flex-wrap gap-3 mt-2"></div>
                        </div>
                    </div>

                </div>{{-- /row --}}

                <div class="text-end mt-4">
                    <a href="{{ route('admin.setting.theme.index') }}" class="btn btn--secondary me-2">
                        @lang('Cancel')
                    </a>
                    <button type="submit" class="btn btn--primary">
                        <i class="fa-solid fa-floppy-disk me-1"></i>
                        {{ $isEdit ? __('Save Changes') : __('Add Theme') }}
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection

@push('style')
<style>
/* Import notes textarea — dark style matching Custom CSS page */
.theme-notes-textarea {
    background: #0a0a0a !important;
    color: #ccc !important;
    font-size: 14px !important;
    resize: vertical;
    border-color: #333 !important;
    min-height: 160px;
}
.theme-notes-textarea:focus {
    background: #0a0a0a !important;
    color: #eee !important;
    border-color: #B89A68 !important;
    box-shadow: 0 0 0 .15rem rgba(184,154,104,.25) !important;
}
.theme-notes-textarea::placeholder { color: #555 !important; }

/* Image thumbnails */
.theme-img-wrap {
    position: relative;
    display: inline-block;
}
.theme-img-thumb {
    width: 120px;
    height: 80px;
    object-fit: cover;
    border-radius: 6px;
    border: 1px solid #333;
    display: block;
}
.theme-img-remove {
    position: absolute;
    top: -8px;
    right: -8px;
    background: #c0392b;
    color: #fff;
    border: none;
    border-radius: 50%;
    width: 22px;
    height: 22px;
    font-size: 10px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background .15s;
    z-index: 1;
}
.theme-img-remove:hover { background: #e74c3c; }

/* New-file preview thumbnails (generated by JS) */
.new-thumb {
    width: 120px;
    height: 80px;
    object-fit: cover;
    border-radius: 6px;
    border: 1px dashed #B89A68;
}
</style>
@endpush

@push('script')
<script>
// Live preview for newly selected files
document.getElementById('previewImagesInput').addEventListener('change', function() {
    var container = document.getElementById('newPreviewThumbs');
    container.innerHTML = '';
    Array.from(this.files).forEach(function(file) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var img = document.createElement('img');
            img.src = e.target.result;
            img.className = 'new-thumb';
            img.title = file.name;
            container.appendChild(img);
        };
        reader.readAsDataURL(file);
    });
});

// Remove existing image via AJAX
document.querySelectorAll('.theme-img-remove').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var themeId  = this.dataset.theme;
        var filename = this.dataset.filename;
        var wrapIdx  = this.dataset.wrap;

        if (!confirm('@lang('Remove this preview image?')')) return;

        var self = this;
        fetch('{{ route('admin.setting.theme.image.delete') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ theme_id: parseInt(themeId), filename: filename })
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.success) {
                var wrap = document.querySelector('.theme-img-wrap[data-wrap="' + wrapIdx + '"]');
                if (wrap) wrap.remove();
            } else {
                alert('@lang('Could not remove image. Please try again.')');
            }
        })
        .catch(function() {
            alert('@lang('Network error. Please try again.')');
        });
    });
});

@unless ($isEdit ?? false)
// Auto-fill slug from name (create mode only)
var nameInput = document.querySelector('input[name="name"]');
var slugInput = document.getElementById('slugInput');
var slugTouched = false;

if (nameInput && slugInput) {
    slugInput.addEventListener('input', function() { slugTouched = true; });
    nameInput.addEventListener('input', function() {
        if (!slugTouched) {
            slugInput.value = this.value
                .toLowerCase()
                .replace(/[^a-z0-9\s_-]/g, '')
                .trim()
                .replace(/\s+/g, '-');
        }
    });
}
@endunless
</script>
@endpush
