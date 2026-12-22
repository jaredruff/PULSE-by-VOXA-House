{{-- TikTok post settings (TikTok Content Sharing Guidelines). Shown only when a TikTok account is selected. --}}
<div class="col-lg-12 d-none" id="tiktokPostOptions">
    <div class="card custom--card mt-3">
        <div class="card-body">
            <h6 class="mb-3"><i class="fa-brands fa-tiktok"></i> @lang('TikTok post settings')</h6>
            <input type="hidden" name="tiktok[form]" value="1" disabled>
            <div id="ttCreators" class="mb-2"></div>
            <div id="ttError" class="alert alert-danger d-none"></div>

            <div class="mb-3">
                <label class="form-label" for="ttPrivacy">@lang('Who can view this video') <span class="text-danger">*</span></label>
                <select class="form-select" id="ttPrivacy" name="tiktok[privacy_level]" disabled>
                    <option value="" selected disabled>@lang('Select who can view it')</option>
                </select>
                <small class="text-muted d-none" id="ttPrivateHint">@lang('Branded content visibility cannot be set to private.')</small>
            </div>

            <div class="mb-3">
                <label class="form-label d-block">@lang('Allow users to')</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" id="ttComment" name="tiktok[allow_comment]" value="1" disabled>
                    <label class="form-check-label" for="ttComment">@lang('Comment')</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" id="ttDuet" name="tiktok[allow_duet]" value="1" disabled>
                    <label class="form-check-label" for="ttDuet">@lang('Duet')</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" id="ttStitch" name="tiktok[allow_stitch]" value="1" disabled>
                    <label class="form-check-label" for="ttStitch">@lang('Stitch')</label>
                </div>
                <small class="d-block text-muted d-none" id="ttDisabledHint">@lang('Greyed-out options are turned off in this account\'s TikTok settings.')</small>
            </div>

            <div class="mb-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="ttDisclose" name="tiktok[disclose]" value="1" disabled>
                    <label class="form-check-label" for="ttDisclose">@lang('Disclose video content')</label>
                </div>
                <small class="text-muted d-block">@lang('Turn on to disclose that this video promotes goods or services in exchange for something of value. Your video could promote yourself, a third party, or both.')</small>
                <div id="ttDiscloseBox" class="ms-4 mt-2 d-none">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="ttYourBrand" name="tiktok[your_brand]" value="1" disabled>
                        <label class="form-check-label" for="ttYourBrand">@lang('Your brand')</label>
                        <small class="d-block text-muted">@lang('You are promoting yourself or your own business. This video will be classified as Brand Organic.')</small>
                    </div>
                    <div class="form-check mt-1">
                        <input class="form-check-input" type="checkbox" id="ttBranded" name="tiktok[branded]" value="1" disabled>
                        <label class="form-check-label" for="ttBranded">@lang('Branded content')</label>
                        <small class="d-block text-muted">@lang('You are promoting another brand or a third party. This video will be classified as Branded Content.')</small>
                    </div>
                    <div id="ttLabelNote" class="small mt-1 fw-semibold"></div>
                </div>
            </div>

            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" id="ttConsent" name="tiktok[consent]" value="1" disabled>
                <label class="form-check-label" for="ttConsent" id="ttConsentText"></label>
            </div>
            <small class="text-muted d-block">
                @lang('After publishing, it may take a few minutes for the video to process and appear on the TikTok profile.')
                <span id="ttMaxDur"></span>
                @lang('Scheduled TikTok posts are published as Only me with comments, Duet and Stitch off.')
            </small>
        </div>
    </div>
</div>

@push('script')
    <script>
        (function($) {
            "use strict";
            var infoUrl = @json(route('user.tiktok.creator.info', ':id'));
            var profileUrl = @json(route('user.tiktok.profile', ':id'));
            var $box = $('#tiktokPostOptions');
            var loaded = {};
            var blocked = '';
            var musicLink = '<a href="https://www.tiktok.com/legal/page/global/music-usage-confirmation/en" target="_blank" rel="noopener">Music Usage Confirmation</a>';
            var bcLink = '<a href="https://www.tiktok.com/legal/page/global/bc-policy/en" target="_blank" rel="noopener">Branded Content Policy</a>';

            function esc(s) {
                return $('<div>').text(s == null ? '' : String(s)).html();
            }

            function selectedTiktok() {
                return $('.account-switch:checked').filter(function() {
                    return String($(this).data('platform-name') || '').toLowerCase() === 'tiktok' || String($(this).data('platform-id')) === '5';
                }).map(function() {
                    return this.value;
                }).get();
            }

            function setEnabled(on) {
                $box.find('input, select').prop('disabled', !on);
            }

            function updateDisclosure() {
                var on = $('#ttDisclose').is(':checked');
                var yourBrand = $('#ttYourBrand').is(':checked');
                var branded = $('#ttBranded').is(':checked');
                $('#ttDiscloseBox').toggleClass('d-none', !on);
                $('select[name="tiktok[privacy_level]"] option[value="SELF_ONLY"]').prop('disabled', on && branded);
                if (on && branded && $('select[name="tiktok[privacy_level]"]').val() === 'SELF_ONLY') {
                    $('select[name="tiktok[privacy_level]"]').prop('selectedIndex', 0);
                }
                $('#ttPrivateHint').toggleClass('d-none', !(on && branded));
                var note = '';
                if (on && branded) note = "Your video will be labeled as 'Paid partnership'.";
                else if (on && yourBrand) note = "Your video will be labeled as 'Promotional content'.";
                else if (on) note = 'You need to indicate if your content promotes yourself, a third party, or both.';
                $('#ttLabelNote').text(note);
                $('#ttConsentText').html("By posting, you agree to TikTok's " + (on && branded ? bcLink + ' and ' : '') + musicLink + '.');
            }

            function render(infos) {
                var html = '', opts = null, cd = false, dd = false, sd = false, maxDur = 0, errs = [];
                infos.forEach(function(r) {
                    if (!r.ok) {
                        errs.push(r.message || 'This TikTok account cannot post right now.');
                        return;
                    }
                    html += '<div class="d-flex align-items-center gap-2 mb-2">' +
                        '<img src="' + esc(r.avatar) + '" width="36" height="36" class="rounded-circle" style="object-fit:cover" alt="">' +
                        '<div><div class="fw-semibold">' + esc(r.nickname) + '</div>' +
                        (r.username ? '<small class="text-muted">@' + esc(r.username) + '</small>' : '') + '</div>' +
                        '<a class="ms-auto small" target="_blank" href="' + esc(profileUrl.replace(':id', r.account_id)) + '">View profile &amp; videos</a></div>';
                    var values = r.privacy_options.map(function(o) { return o.value; });
                    opts = opts === null ? r.privacy_options : opts.filter(function(o) { return values.indexOf(o.value) !== -1; });
                    cd = cd || r.comment_disabled;
                    dd = dd || r.duet_disabled;
                    sd = sd || r.stitch_disabled;
                    if (r.max_duration && (!maxDur || r.max_duration < maxDur)) maxDur = r.max_duration;
                });
                $('#ttCreators').html(html ? '<small class="text-muted d-block mb-1">Posting to TikTok as</small>' + html : '');
                blocked = errs.join(' ');
                $('#ttError').toggleClass('d-none', !blocked).text(blocked);

                var $sel = $('select[name="tiktok[privacy_level]"]'), prev = $sel.val();
                $sel.find('option').not(':first').remove();
                (opts || []).forEach(function(o) {
                    $sel.append($('<option>').val(o.value).text(o.label));
                });
                if (prev && $sel.find('option[value="' + prev + '"]').length) $sel.val(prev);
                else $sel.prop('selectedIndex', 0);

                setEnabled(true);
                $sel.find('option:first').prop('disabled', true);
                $('#ttComment').prop('disabled', cd); if (cd) $('#ttComment').prop('checked', false);
                $('#ttDuet').prop('disabled', dd); if (dd) $('#ttDuet').prop('checked', false);
                $('#ttStitch').prop('disabled', sd); if (sd) $('#ttStitch').prop('checked', false);
                $('#ttDisabledHint').toggleClass('d-none', !(cd || dd || sd));
                $('#ttMaxDur').text(maxDur ? 'Videos can be up to ' + maxDur + ' seconds for this account.' : '');
                updateDisclosure();
            }

            function refresh() {
                var ids = selectedTiktok();
                $box.toggleClass('d-none', ids.length === 0);
                setEnabled(false);
                if (!ids.length) return;
                var infos = [], pending = ids.length;
                ids.forEach(function(id) {
                    if (loaded[id]) {
                        infos.push(loaded[id]);
                        if (--pending === 0) render(infos);
                        return;
                    }
                    $.getJSON(infoUrl.replace(':id', id)).done(function(r) {
                        loaded[id] = r;
                        infos.push(r);
                    }).fail(function() {
                        infos.push({ ok: false, message: 'Could not check this TikTok account. Please reload the page.' });
                    }).always(function() {
                        if (--pending === 0) render(infos);
                    });
                });
            }

            function problem() {
                if (!selectedTiktok().length) return '';
                if (blocked) return blocked;
                if (!$('select[name="tiktok[privacy_level]"]').val()) return 'Choose who can view this TikTok video.';
                if ($('#ttDisclose').is(':checked') && !$('#ttYourBrand').is(':checked') && !$('#ttBranded').is(':checked')) {
                    return 'You need to indicate if your content promotes yourself, a third party, or both.';
                }
                if (!$('#ttConsent').is(':checked')) return "Please agree to TikTok's terms before posting.";
                return '';
            }

            document.addEventListener('click', function(e) {
                var btn = e.target && e.target.closest ? e.target.closest('.submit-btn') : null;
                if (!btn || btn.getAttribute('data-type') === 'draft') return;
                var msg = problem();
                if (!msg) return;
                e.preventDefault();
                e.stopImmediatePropagation();
                $('#ttError').removeClass('d-none').text(msg);
                if (typeof notify === 'function') notify('error', msg);
                $box[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
            }, true);

            $(document).on('change click', '.account-switch, .platform-type', function() {
                setTimeout(refresh, 0);
            });
            $(document).on('change', '#ttDisclose, #ttYourBrand, #ttBranded', updateDisclosure);
            $(function() {
                updateDisclosure();
                refresh();
            });
        })(jQuery);
    </script>
@endpush
