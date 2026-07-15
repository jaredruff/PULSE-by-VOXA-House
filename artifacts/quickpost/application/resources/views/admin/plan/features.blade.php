@extends('admin.layouts.app')
@section('panel')

{{-- ── Add new feature row ─────────────────────────────────────────────── --}}
<div class="row mb-4">
    <div class="col-lg-12">
        <div class="card br--solid radius--base bg--white">
            <div class="card-header">
                <h5 class="mb-0"><i class="fa-solid fa-plus-circle me-2"></i>@lang('Add Comparison Feature Row')</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.plan.features.store') }}" method="POST">
                    @csrf
                    <div class="row g-3 align-items-end">
                        <div class="col-md-6">
                            <label class="form-label">@lang('Label') <span class="text--danger">*</span></label>
                            <input type="text" name="label" class="form-control" placeholder="@lang('e.g. Team Members')" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">@lang('Feature Key') <small class="text--muted">(@lang('auto-generated if blank'))</small></label>
                            <input type="text" name="feature_key" class="form-control" placeholder="@lang('e.g. team_members')">
                        </div>
                        <div class="col-md-1">
                            <button type="submit" class="btn btn--primary w-100"><i class="fa-solid fa-plus"></i></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- ── Existing feature rows ───────────────────────────────────────────── --}}
<div class="row">
    <div class="col-lg-12">
        <div class="card br--solid radius--base bg--white">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fa-solid fa-table-list me-2"></i>@lang('Comparison Feature Rows')</h5>
                <div class="d-flex align-items-center gap-2">
                    <small class="text--muted"><i class="fa-solid fa-grip-lines me-1"></i>@lang('Drag rows to reorder')</small>
                    <span class="badge badge--primary">{{ $features->count() }} @lang('rows')</span>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table--light style--two mb-0">
                        <thead>
                            <tr>
                                <th style="width:40px"></th>
                                <th>@lang('Label')</th>
                                <th>@lang('Feature Key')</th>
                                <th>@lang('Active')</th>
                                <th>@lang('Actions')</th>
                            </tr>
                        </thead>
                        <tbody id="features-sortable">
                            @forelse($features as $feature)
                            <tr data-id="{{ $feature->id }}" class="feature-row">
                                <td class="drag-handle text-center" style="cursor:grab; color:#aaa;">
                                    <i class="fa-solid fa-grip-vertical"></i>
                                </td>
                                <td>
                                    <form action="{{ route('admin.plan.features.update', $feature->id) }}" method="POST" class="d-flex gap-2 align-items-center feature-inline-form">
                                        @csrf
                                        <input type="hidden" name="sort_order" value="{{ $feature->sort_order }}">
                                        <input type="text" name="label" class="form-control form-control-sm" value="{{ $feature->label }}" required style="min-width:180px">
                                </td>
                                <td>
                                    <code class="text--muted small">{{ $feature->feature_key }}</code>
                                </td>
                                <td>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="is_active" @checked($feature->is_active)>
                                    </div>
                                </td>
                                <td>
                                        <button type="submit" class="btn btn--primary btn-sm"><i class="fa-solid fa-floppy-disk"></i> @lang('Save')</button>
                                    </form>
                                    <form action="{{ route('admin.plan.features.destroy', $feature->id) }}" method="POST" class="d-inline" onsubmit="return confirm('@lang('Delete this feature row and all its plan values?')')">
                                        @csrf
                                        <button type="submit" class="btn btn--danger btn-sm"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text--muted py-4">@lang('No feature rows yet. Add one above.')</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('admin.plan.index') }}" class="btn btn-sm btn--primary"><i class="fa-solid fa-arrow-left"></i> @lang('Back to Plans')</a>
@endpush

@push('script')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.3/Sortable.min.js"></script>
<script>
(function () {
    var tbody = document.getElementById('features-sortable');
    if (!tbody) return;

    var reorderUrl  = '{{ route('admin.plan.features.reorder') }}';
    var csrfToken   = '{{ csrf_token() }}';
    var saveTimeout = null;

    Sortable.create(tbody, {
        handle: '.drag-handle',
        animation: 150,
        ghostClass: 'sortable-ghost',
        onEnd: function () {
            clearTimeout(saveTimeout);
            saveTimeout = setTimeout(saveOrder, 300);
        }
    });

    function saveOrder() {
        var ids = Array.from(tbody.querySelectorAll('tr[data-id]'))
                       .map(function (tr) { return tr.dataset.id; });

        fetch(reorderUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ ids: ids })
        })
        .then(function (res) { return res.json(); })
        .then(function (data) {
            if (data.success) {
                showToast('Order saved', 'success');
            }
        })
        .catch(function () {
            showToast('Could not save order — please refresh', 'error');
        });
    }

    function showToast(message, type) {
        var toast = document.createElement('div');
        toast.textContent = message;
        toast.style.cssText = [
            'position:fixed',
            'bottom:24px',
            'right:24px',
            'padding:10px 18px',
            'border-radius:6px',
            'font-size:13px',
            'font-weight:600',
            'color:#fff',
            'z-index:9999',
            'box-shadow:0 2px 8px rgba(0,0,0,.25)',
            'background:' + (type === 'success' ? '#2e7d32' : '#c62828')
        ].join(';');
        document.body.appendChild(toast);
        setTimeout(function () { toast.remove(); }, 2500);
    }
})();
</script>
<style>
.sortable-ghost { opacity: .4; background: #f0f4ff; }
.drag-handle:hover { color: #555 !important; }
tr.feature-row:hover .drag-handle { color: #777 !important; }
</style>
@endpush
