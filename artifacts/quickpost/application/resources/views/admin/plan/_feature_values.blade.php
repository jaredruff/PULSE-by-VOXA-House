{{--
    Partial: Comparison-table feature values editor.
    Include in both plan create and plan edit forms.
    Expects: $featureRows (Collection<PlanFeatureRow>), $featureValues (keyed by feature_row_id, optional)
--}}
@if($featureRows->isNotEmpty())
<div class="col-lg-12 mt-4">
    <div class="card br--solid radius--sm bg--light mb-0">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw--600"><i class="fa-solid fa-table-columns me-2"></i>@lang('Comparison Table Features')</h6>
            <small class="text--muted">
                <a href="{{ route('admin.plan.features.index') }}" target="_blank">@lang('Manage rows')</a>
            </small>
        </div>
        <div class="card-body">
            <p class="text--muted small mb-3">@lang('Set how this plan appears in the public pricing comparison table. Choose ✓ Check, ✗ Cross, or enter a custom text value for each row.')</p>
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
                            $existingType  = $featureValues[$row->id]['value_type']  ?? 'cross';
                            $existingText  = $featureValues[$row->id]['text_value']  ?? '';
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
        </div>
    </div>
</div>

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
@endif
