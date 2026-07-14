<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use App\Mail\ActionPlanMail;
use App\Models\GeneralSetting;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('mail:test-action-plan {email? : Recipient email address}', function () {
    $email = $this->argument('email');

    if (!$email) {
        $general = GeneralSetting::first();
        $email = $general->email_from ?? null;
    }

    if (!$email) {
        $this->error('No email address provided and no MAIL_FROM_ADDRESS configured.');
        $this->line('Usage: php artisan mail:test-action-plan you@example.com');
        return 1;
    }

    $this->info("Sending test action plan email to: {$email}");

    $dummyPlan = [
        'executive_summary'         => 'This is a test delivery of the VOXA House Social Media Action Plan email. Your real plan will include a full strategic overview of your business.',
        'target_audience'           => 'Your target audience profile will be detailed here based on your questionnaire answers.',
        'recommended_platforms'     => [['platform' => 'Instagram', 'reason' => 'High visual engagement for your industry.']],
        'content_pillars'           => [['pillar' => 'Behind the Scenes', 'description' => 'Show your process and team culture.']],
        'posting_schedule'          => [['platform' => 'Instagram', 'frequency' => '4x per week', 'best_times' => '9am, 12pm, 6pm']],
        'brand_voice'               => 'Professional yet approachable, with a warm editorial tone.',
        'competitive_opportunities' => 'Short-form video content is under-utilised in your sector.',
        'ninety_day_plan'           => [
            'phase1' => ['label' => 'Days 1–30: Foundation', 'actions' => ['Set up profile bios', 'Define content pillars']],
            'phase2' => ['label' => 'Days 31–60: Growth',    'actions' => ['Launch first campaign', 'Begin weekly posting cadence']],
            'phase3' => ['label' => 'Days 61–90: Optimise',  'actions' => ['Analyse top content', 'Double down on what works']],
        ],
        'kpis'                  => ['Follower growth', 'Engagement rate', 'Link clicks'],
        'recommended_services'  => [['service' => 'Full Management', 'reason' => 'Delegates all content creation and posting.']],
        'next_steps'            => ['Book a strategy session', 'Share your brand assets', 'Review your 90-day plan'],
    ];

    $tmpDir  = storage_path('app/action-plans');
    if (!is_dir($tmpDir)) {
        mkdir($tmpDir, 0755, true);
    }

    $pdfPath = $tmpDir . '/test-action-plan.pdf';

    try {
        $logoPath = dirname(base_path()) . '/assets/images/general/logo_white.png';
        $logoB64  = file_exists($logoPath) ? base64_encode(file_get_contents($logoPath)) : '';

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('Template::action_plan_pdf', [
            'plan'         => $dummyPlan,
            'businessName' => 'Test Business',
            'date'         => now()->format('F Y'),
            'logoB64'      => $logoB64,
        ]);
        $pdf->setPaper('A4', 'portrait');
        file_put_contents($pdfPath, $pdf->output());

        Mail::to($email)->send(new ActionPlanMail($pdfPath, 'Test Business'));

        $this->info('✓ Test action plan email sent successfully.');
        return 0;
    } catch (\Throwable $e) {
        $this->error('Failed: ' . $e->getMessage());
        return 1;
    }
})->purpose('Send a test action plan email to verify SMTP delivery is working');
