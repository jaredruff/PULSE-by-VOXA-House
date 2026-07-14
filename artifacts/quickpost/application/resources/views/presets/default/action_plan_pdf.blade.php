<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #1a1a1a; background: #fff; }

/* ── Cover page ─────────────────────────────────────────── */
.cover {
    background: #0a0a0a;
    width: 100%;
    min-height: 840px;
    padding: 0;
    page-break-after: always;
    position: relative;
}
.cover-inner {
    padding: 80px 60px 60px;
    text-align: center;
}
.cover-logo {
    width: 200px;
    margin: 0 auto 40px;
    display: block;
}
.cover-eyebrow {
    font-size: 10px;
    letter-spacing: 0.25em;
    text-transform: uppercase;
    color: #c9a96e;
    font-weight: bold;
    margin-bottom: 24px;
}
.cover-title {
    font-size: 28px;
    font-weight: bold;
    color: #f5f0e8;
    line-height: 1.2;
    margin-bottom: 16px;
    letter-spacing: 0.04em;
    text-transform: uppercase;
}
.cover-rule {
    width: 60px;
    height: 2px;
    background: #c9a96e;
    margin: 24px auto;
}
.cover-business {
    font-size: 16px;
    color: #c9a96e;
    font-weight: bold;
    margin-bottom: 12px;
    letter-spacing: 0.05em;
}
.cover-date {
    font-size: 11px;
    color: rgba(245,240,232,0.5);
    letter-spacing: 0.1em;
    text-transform: uppercase;
}
.cover-footer {
    position: absolute;
    bottom: 40px;
    left: 0;
    right: 0;
    text-align: center;
    font-size: 9px;
    color: rgba(245,240,232,0.3);
    letter-spacing: 0.1em;
}
.cover-disclaimer {
    font-size: 9px;
    color: rgba(245,240,232,0.35);
    margin-top: 48px;
    line-height: 1.6;
    max-width: 400px;
    margin-left: auto;
    margin-right: auto;
}

/* ── Content pages ──────────────────────────────────────── */
.page {
    padding: 52px 52px 48px;
    page-break-after: always;
}
.page:last-child {
    page-break-after: avoid;
}

/* Page header bar */
.page-header {
    border-bottom: 2px solid #0a0a0a;
    padding-bottom: 14px;
    margin-bottom: 28px;
}
.page-header-eyebrow {
    font-size: 8px;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: #c9a96e;
    font-weight: bold;
    margin-bottom: 4px;
}
.page-header-title {
    font-size: 18px;
    font-weight: bold;
    color: #0a0a0a;
    line-height: 1.2;
}
.page-header-meta {
    font-size: 9px;
    color: #9ca3af;
    margin-top: 4px;
}

/* Content elements */
.section-label {
    font-size: 8px;
    font-weight: bold;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: #c9a96e;
    margin-bottom: 8px;
    margin-top: 20px;
}
.section-label:first-child {
    margin-top: 0;
}
.body-text {
    font-size: 11px;
    line-height: 1.7;
    color: #374151;
    margin-bottom: 12px;
}
.gold-rule {
    height: 1px;
    background: #e8d9b8;
    margin: 20px 0;
}

/* Platform/pillar cards */
.card-grid {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 16px;
}
.card-grid td {
    vertical-align: top;
    padding: 0 8px 10px 0;
    width: 50%;
}
.card-grid td:last-child {
    padding-right: 0;
}
.card {
    background: #f9fafb;
    border-left: 3px solid #c9a96e;
    padding: 10px 12px;
    border-radius: 2px;
}
.card-title {
    font-size: 10px;
    font-weight: bold;
    color: #0a0a0a;
    margin-bottom: 4px;
}
.card-body {
    font-size: 10px;
    color: #6b7280;
    line-height: 1.5;
}

/* Schedule table */
.schedule-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 16px;
    font-size: 10px;
}
.schedule-table th {
    background: #0a0a0a;
    color: #c9a96e;
    padding: 8px 10px;
    text-align: left;
    font-size: 8px;
    letter-spacing: 0.1em;
    text-transform: uppercase;
}
.schedule-table td {
    padding: 8px 10px;
    border-bottom: 1px solid #e5e7eb;
    color: #374151;
    vertical-align: top;
}
.schedule-table tr:last-child td {
    border-bottom: none;
}
.schedule-table tr:nth-child(even) td {
    background: #f9fafb;
}

/* 90-day plan */
.phase-box {
    border: 1px solid #e5e7eb;
    border-top: 3px solid #c9a96e;
    padding: 14px 16px;
    margin-bottom: 12px;
    border-radius: 2px;
}
.phase-label {
    font-size: 9px;
    font-weight: bold;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: #c9a96e;
    margin-bottom: 6px;
}
.phase-title {
    font-size: 11px;
    font-weight: bold;
    color: #0a0a0a;
    margin-bottom: 10px;
}
.phase-action {
    font-size: 10px;
    color: #374151;
    line-height: 1.5;
    padding-left: 12px;
    margin-bottom: 4px;
    position: relative;
}

/* KPI list */
.kpi-item {
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    padding: 8px 12px;
    margin-bottom: 6px;
    border-radius: 2px;
    font-size: 10px;
    color: #374151;
}

/* Next steps */
.step-item {
    padding: 10px 12px 10px 40px;
    margin-bottom: 8px;
    background: #f9fafb;
    border-radius: 2px;
    font-size: 10px;
    color: #374151;
    line-height: 1.5;
    position: relative;
}
.step-num {
    position: absolute;
    left: 12px;
    top: 10px;
    font-size: 10px;
    font-weight: bold;
    color: #c9a96e;
}

/* CTA box */
.cta-box {
    background: #0a0a0a;
    padding: 24px 28px;
    border-radius: 4px;
    text-align: center;
    margin-top: 20px;
}
.cta-box-title {
    font-size: 14px;
    font-weight: bold;
    color: #f5f0e8;
    margin-bottom: 8px;
}
.cta-box-sub {
    font-size: 10px;
    color: rgba(245,240,232,0.65);
    line-height: 1.6;
    margin-bottom: 12px;
}
.cta-box-btn {
    font-size: 10px;
    font-weight: bold;
    color: #c9a96e;
    letter-spacing: 0.08em;
}

/* Page footer (stamp) */
.page-footer {
    margin-top: 28px;
    border-top: 1px solid #e5e7eb;
    padding-top: 10px;
    font-size: 8px;
    color: #d1d5db;
    letter-spacing: 0.08em;
}
</style>
</head>
<body>

{{-- ──────────────────────────────────────────────────────────
     COVER PAGE
────────────────────────────────────────────────────────── --}}
<div class="cover">
    <div class="cover-inner">
        <img class="cover-logo" src="data:image/png;base64,{{ $logoB64 }}" alt="VOXA House">
        <div class="cover-rule"></div>
        <div class="cover-eyebrow">VOXA House &mdash; Creator Network</div>
        <div class="cover-title">Social Media<br>Action Plan</div>
        <div class="cover-rule"></div>
        <div class="cover-business">{{ $businessName }}</div>
        <div class="cover-date">Prepared {{ $date }}</div>
        <div class="cover-disclaimer">
            This report was generated by VOXA House based on the information provided in
            your Social Media Action Plan questionnaire. Recommendations are tailored to
            your specific business, audience, and goals.
        </div>
    </div>
    <div class="cover-footer">CONFIDENTIAL &mdash; VOXA HOUSE &mdash; VOXAHOUSE.COM</div>
</div>

{{-- ──────────────────────────────────────────────────────────
     PAGE 1: Executive Summary + Target Audience
────────────────────────────────────────────────────────── --}}
<div class="page">
    <div class="page-header">
        <div class="page-header-eyebrow">VOXA HOUSE &mdash; SOCIAL MEDIA ACTION PLAN</div>
        <div class="page-header-title">Executive Summary &amp; Target Audience</div>
        <div class="page-header-meta">{{ $businessName }} &mdash; {{ $date }}</div>
    </div>

    <div class="section-label">Executive Summary</div>
    <div class="body-text">{{ $plan['executive_summary'] ?? 'N/A' }}</div>

    <div class="gold-rule"></div>

    <div class="section-label">Your Target Audience</div>
    <div class="body-text">{{ $plan['target_audience'] ?? 'N/A' }}</div>

    <div class="page-footer">VOXA HOUSE &mdash; CONFIDENTIAL &mdash; PAGE 1 OF 10</div>
</div>

{{-- ──────────────────────────────────────────────────────────
     PAGE 2: Recommended Platforms
────────────────────────────────────────────────────────── --}}
<div class="page">
    <div class="page-header">
        <div class="page-header-eyebrow">VOXA HOUSE &mdash; SOCIAL MEDIA ACTION PLAN</div>
        <div class="page-header-title">Recommended Platforms</div>
        <div class="page-header-meta">{{ $businessName }} &mdash; {{ $date }}</div>
    </div>

    <div class="body-text">
        Based on your business, audience, and goals, we recommend focusing your efforts on the following platforms:
    </div>

    @if(!empty($plan['recommended_platforms']))
        @php $platforms = $plan['recommended_platforms']; $i = 0; @endphp
        <table class="card-grid">
        @foreach($platforms as $p)
            @if($i % 2 === 0)<tr>@endif
            <td>
                <div class="card">
                    <div class="card-title">{{ $p['platform'] ?? '' }}</div>
                    <div class="card-body">{{ $p['reason'] ?? '' }}</div>
                </div>
            </td>
            @if($i % 2 === 1)</tr>@endif
            @php $i++; @endphp
        @endforeach
        @if($i % 2 === 1)<td></td></tr>@endif
        </table>
    @endif

    <div class="page-footer">VOXA HOUSE &mdash; CONFIDENTIAL &mdash; PAGE 2 OF 10</div>
</div>

{{-- ──────────────────────────────────────────────────────────
     PAGE 3: Content Pillars
────────────────────────────────────────────────────────── --}}
<div class="page">
    <div class="page-header">
        <div class="page-header-eyebrow">VOXA HOUSE &mdash; SOCIAL MEDIA ACTION PLAN</div>
        <div class="page-header-title">Content Pillars</div>
        <div class="page-header-meta">{{ $businessName }} &mdash; {{ $date }}</div>
    </div>

    <div class="body-text">
        Your content pillars are the core themes that will anchor every piece of content you create.
        Staying consistent with these pillars builds a recognisable brand presence over time.
    </div>

    @if(!empty($plan['content_pillars']))
        @php $pillars = $plan['content_pillars']; $i = 0; @endphp
        <table class="card-grid">
        @foreach($pillars as $p)
            @if($i % 2 === 0)<tr>@endif
            <td>
                <div class="card">
                    <div class="card-title">{{ $p['pillar'] ?? '' }}</div>
                    <div class="card-body">{{ $p['description'] ?? '' }}</div>
                </div>
            </td>
            @if($i % 2 === 1)</tr>@endif
            @php $i++; @endphp
        @endforeach
        @if($i % 2 === 1)<td></td></tr>@endif
        </table>
    @endif

    <div class="page-footer">VOXA HOUSE &mdash; CONFIDENTIAL &mdash; PAGE 3 OF 10</div>
</div>

{{-- ──────────────────────────────────────────────────────────
     PAGE 4: Posting Schedule
────────────────────────────────────────────────────────── --}}
<div class="page">
    <div class="page-header">
        <div class="page-header-eyebrow">VOXA HOUSE &mdash; SOCIAL MEDIA ACTION PLAN</div>
        <div class="page-header-title">Recommended Posting Schedule</div>
        <div class="page-header-meta">{{ $businessName }} &mdash; {{ $date }}</div>
    </div>

    <div class="body-text">
        Consistency is the most important factor in social media growth. The schedule below
        is designed to maximise your reach on each platform without creating an unsustainable workload.
    </div>

    @if(!empty($plan['posting_schedule']))
        <table class="schedule-table">
            <thead>
                <tr>
                    <th>Platform</th>
                    <th>Posting Frequency</th>
                    <th>Best Times</th>
                </tr>
            </thead>
            <tbody>
                @foreach($plan['posting_schedule'] as $s)
                <tr>
                    <td><strong>{{ $s['platform'] ?? '' }}</strong></td>
                    <td>{{ $s['frequency'] ?? '' }}</td>
                    <td>{{ $s['best_times'] ?? '' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="page-footer">VOXA HOUSE &mdash; CONFIDENTIAL &mdash; PAGE 4 OF 10</div>
</div>

{{-- ──────────────────────────────────────────────────────────
     PAGE 5: Brand Voice + Competitive Opportunities
────────────────────────────────────────────────────────── --}}
<div class="page">
    <div class="page-header">
        <div class="page-header-eyebrow">VOXA HOUSE &mdash; SOCIAL MEDIA ACTION PLAN</div>
        <div class="page-header-title">Brand Voice &amp; Competitive Opportunities</div>
        <div class="page-header-meta">{{ $businessName }} &mdash; {{ $date }}</div>
    </div>

    <div class="section-label">Brand Voice &amp; Identity</div>
    <div class="body-text">{{ $plan['brand_voice'] ?? 'N/A' }}</div>

    <div class="gold-rule"></div>

    <div class="section-label">Competitive Opportunities</div>
    <div class="body-text">{{ $plan['competitive_opportunities'] ?? 'N/A' }}</div>

    <div class="page-footer">VOXA HOUSE &mdash; CONFIDENTIAL &mdash; PAGE 5 OF 10</div>
</div>

{{-- ──────────────────────────────────────────────────────────
     PAGE 6: 90-Day Action Plan
────────────────────────────────────────────────────────── --}}
<div class="page">
    <div class="page-header">
        <div class="page-header-eyebrow">VOXA HOUSE &mdash; SOCIAL MEDIA ACTION PLAN</div>
        <div class="page-header-title">Your 90-Day Action Plan</div>
        <div class="page-header-meta">{{ $businessName }} &mdash; {{ $date }}</div>
    </div>

    <div class="body-text">
        Your roadmap is broken into three phases. Each phase builds on the last, giving you
        a clear sequence of priorities to follow over your first 90 days.
    </div>

    @php $plan90 = $plan['ninety_day_plan'] ?? []; @endphp

    @foreach(['phase1' => 'Phase 1 — Days 1–30', 'phase2' => 'Phase 2 — Days 31–60', 'phase3' => 'Phase 3 — Days 61–90'] as $key => $label)
        @if(!empty($plan90[$key]))
        <div class="phase-box">
            <div class="phase-label">{{ $label }}</div>
            <div class="phase-title">{{ $plan90[$key]['label'] ?? '' }}</div>
            @foreach($plan90[$key]['actions'] ?? [] as $action)
            <div class="phase-action">&bull; &nbsp;{{ $action }}</div>
            @endforeach
        </div>
        @endif
    @endforeach

    <div class="page-footer">VOXA HOUSE &mdash; CONFIDENTIAL &mdash; PAGE 6 OF 10</div>
</div>

{{-- ──────────────────────────────────────────────────────────
     PAGE 7: KPIs
────────────────────────────────────────────────────────── --}}
<div class="page">
    <div class="page-header">
        <div class="page-header-eyebrow">VOXA HOUSE &mdash; SOCIAL MEDIA ACTION PLAN</div>
        <div class="page-header-title">Key Performance Indicators</div>
        <div class="page-header-meta">{{ $businessName }} &mdash; {{ $date }}</div>
    </div>

    <div class="body-text">
        Track these metrics monthly to measure the success of your social media strategy.
        Consistent monitoring allows you to identify what is working and adjust quickly.
    </div>

    @foreach($plan['kpis'] ?? [] as $kpi)
    <div class="kpi-item">&#10003; &nbsp; {{ $kpi }}</div>
    @endforeach

    <div class="page-footer">VOXA HOUSE &mdash; CONFIDENTIAL &mdash; PAGE 7 OF 10</div>
</div>

{{-- ──────────────────────────────────────────────────────────
     PAGE 8: Recommended Services + Next Steps + CTA
────────────────────────────────────────────────────────── --}}
<div class="page">
    <div class="page-header">
        <div class="page-header-eyebrow">VOXA HOUSE &mdash; SOCIAL MEDIA ACTION PLAN</div>
        <div class="page-header-title">Recommended Services &amp; Your Next Steps</div>
        <div class="page-header-meta">{{ $businessName }} &mdash; {{ $date }}</div>
    </div>

    <div class="section-label">Recommended VOXA House Services</div>
    @if(!empty($plan['recommended_services']))
        @php $services = $plan['recommended_services']; $i = 0; @endphp
        <table class="card-grid">
        @foreach($services as $s)
            @if($i % 2 === 0)<tr>@endif
            <td>
                <div class="card">
                    <div class="card-title">{{ $s['service'] ?? '' }}</div>
                    <div class="card-body">{{ $s['reason'] ?? '' }}</div>
                </div>
            </td>
            @if($i % 2 === 1)</tr>@endif
            @php $i++; @endphp
        @endforeach
        @if($i % 2 === 1)<td></td></tr>@endif
        </table>
    @endif

    <div class="gold-rule"></div>

    <div class="section-label">Your Priority Next Steps</div>
    @foreach($plan['next_steps'] ?? [] as $index => $step)
    <div class="step-item">
        <span class="step-num">{{ $index + 1 }}.</span>
        {{ $step }}
    </div>
    @endforeach

    <div class="cta-box">
        <div class="cta-box-title">Ready to Put This Plan Into Action?</div>
        <div class="cta-box-sub">
            VOXA House can manage your entire social media presence — from content creation
            to scheduling, reporting, and growth strategy. Let our team execute this plan for you.
        </div>
        <div class="cta-box-btn">VOXAHOUSE.COM &mdash; BOOK YOUR STRATEGY SESSION</div>
    </div>

    <div class="page-footer">VOXA HOUSE &mdash; CONFIDENTIAL &mdash; PAGE 8 OF 10 &mdash; voxahouse.com</div>
</div>

</body>
</html>
