@extends('admin.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card br--solid radius--base bg--white">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="mb-0"><i class="fa-solid fa-gift me-2"></i>@lang('Free Plan — Comparison Table Features')</h5>
                <a href="{{ route('admin.plan.index') }}" class="btn btn--sm btn--outline-primary">@lang('Back to Plans')</a>
            </div>
            <form action="{{ route('admin.plan.free.features.update') }}" method="POST">
                @csrf
                <div class="card-body">
                    <p class="text--muted mb-3">@lang('Set how the Free plan appears in the public pricing comparison table. Choose ✓ Check, ✗ Cross, or enter a custom text value for each row.')</p>

                    @if($featureRows->isEmpty())
                        <p class="text--muted text-center py-3">@lang('No feature rows defined yet. Add some from') <a href="{{ route('admin.plan.features.index') }}">@lang('Manage Feature Rows')</a>.</p>
                    @else
                    <div class="table-responsive">
                        <table class="table table--light mb-0">
                            <thead>
                                <tr>
                                    <th>@lang('Feature')</th>
                                    <th style="width:160px">@lang('Status')</th>
                                    <th>@lang('Custom Text') <small class="text--muted">(@lang('only when "Text" is selected'))</small></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($featureRows as $row)
                                @php
                                    $existingType = $featureValues[$row->id]['value_type'] ?? 'cross';
                                    $existingText = $featureValues[$row->id]['text_value'] ?? '';
                                @endphp
                                <tr>
                                    <td>
                                        <span class="fw--500">{{ $row->label }}</span>
                                        @if(!$row->is_active)
                                            <span class="badge badge--warning ms-1">@lang('hidden')</span>
                                        @endif
                                    </td>
                                    <td>
                                        <select name="feature_values[{{ $row->id }}][value_type]" class="form-control form-control-sm fv-type-select" data-row="{{ $row->id }}">
                                            <option value="check" @selected($existingType === 'check')>✓ @lang('Check')</option>
                                            <option value="cross" @selected($existingType === 'cross')>✗ @lang('Cross')</option>
                                            <option value="text"  @selected($existingType === 'text')>✎ @lang('Text')</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text"
                                            name="feature_values[{{ $row->id }}][text_value]"
                                            class="form-control form-control-sm fv-text-input"
                                            data-row="{{ $row->id }}"
                                            value="{{ $existingText }}"
                                            placeholder="@lang('e.g. Up to 5')"
                                            @if($existingType !== 'text') style="display:none" @endif>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
                @if($featureRows->isNotEmpty())
                <div class="card-footer">
                    <button type="submit" class="btn btn--primary">@lang('Save Free Plan Features')</button>
                </div>
                @endif
            </form>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
(function() {
    document.querySelectorAll('.fv-type-select').forEach(function(sel) {
        sel.addEventListener('change', function() {
            var row  = this.dataset.row;
            var text = document.querySelector('.fv-text-input[data-row="' + row + '"]');
            if (text) text.style.display = this.value === 'text' ? '' : 'none';
        });
    });
})();
</script>
@endpush
