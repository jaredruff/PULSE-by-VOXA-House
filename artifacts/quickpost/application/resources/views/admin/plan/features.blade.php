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
                        <div class="col-md-5">
                            <label class="form-label">@lang('Label') <span class="text--danger">*</span></label>
                            <input type="text" name="label" class="form-control" placeholder="@lang('e.g. Team Members')" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">@lang('Feature Key') <small class="text--muted">(@lang('auto-generated if blank'))</small></label>
                            <input type="text" name="feature_key" class="form-control" placeholder="@lang('e.g. team_members')">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">@lang('Sort Order')</label>
                            <input type="number" name="sort_order" class="form-control" value="0" min="0" max="9999">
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
                <span class="badge badge--primary">{{ $features->count() }} @lang('rows')</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table--light style--two mb-0">
                        <thead>
                            <tr>
                                <th>@lang('Label')</th>
                                <th>@lang('Feature Key')</th>
                                <th>@lang('Sort Order')</th>
                                <th>@lang('Active')</th>
                                <th>@lang('Actions')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($features as $feature)
                            <tr>
                                <td>
                                    <form action="{{ route('admin.plan.features.update', $feature->id) }}" method="POST" class="d-flex gap-2 align-items-center feature-inline-form">
                                        @csrf
                                        <input type="text" name="label" class="form-control form-control-sm" value="{{ $feature->label }}" required style="min-width:180px">
                                </td>
                                <td>
                                    <code class="text--muted small">{{ $feature->feature_key }}</code>
                                </td>
                                <td>
                                    <input type="number" name="sort_order" class="form-control form-control-sm" value="{{ $feature->sort_order }}" min="0" max="9999" style="width:80px">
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
