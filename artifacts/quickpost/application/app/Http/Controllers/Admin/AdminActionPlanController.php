<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActionPlanSubmission;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminActionPlanController extends Controller
{
    public function index(Request $request)
    {
        $pageTitle = 'Action Plan Submissions';

        $query = ActionPlanSubmission::latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('email', 'like', '%' . $search . '%');
        }

        if ($request->filled('date')) {
            try {
                $dateRange = explode(' - ', $request->date);
                if (count($dateRange) === 2) {
                    $from = Carbon::parse(trim($dateRange[0]))->startOfDay();
                    $to   = Carbon::parse(trim($dateRange[1]))->endOfDay();
                    $query->whereBetween('created_at', [$from, $to]);
                }
            } catch (\Exception $e) {
                // Silently ignore invalid date range input
            }
        }

        $submissions = $query->paginate(getPaginate())->withQueryString();

        return view('admin.action_plan.list', compact('pageTitle', 'submissions'));
    }

    public function detail($id)
    {
        $pageTitle  = 'Action Plan Submission Detail';
        $submission = ActionPlanSubmission::findOrFail($id);

        return view('admin.action_plan.detail', compact('pageTitle', 'submission'));
    }

    public function download($id)
    {
        $submission = ActionPlanSubmission::findOrFail($id);

        if (!$submission->pdf_path || !file_exists($submission->pdf_path)) {
            $notify[] = ['error', 'PDF not found for this submission.'];
            return back()->withNotify($notify);
        }

        $businessName = \Illuminate\Support\Str::limit($submission->q1, 40);
        $filename     = 'action-plan-' . \Illuminate\Support\Str::slug($businessName) . '.pdf';

        return response()->download($submission->pdf_path, $filename, [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
