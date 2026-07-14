<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ActionPlanMail;
use App\Models\ActionPlanSubmission;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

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

        if ($request->filled('lead_status')) {
            $query->where('lead_status', $request->lead_status);
        }

        $submissions  = $query->paginate(getPaginate())->withQueryString();
        $leadStatuses = ActionPlanSubmission::leadStatuses();

        return view('admin.action_plan.list', compact('pageTitle', 'submissions', 'leadStatuses'));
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

    public function updateLeadStatus(Request $request, $id)
    {
        $submission = ActionPlanSubmission::findOrFail($id);

        $request->validate([
            'lead_status' => 'required|in:new,contacted,closed',
        ]);

        $submission->update(['lead_status' => $request->lead_status]);

        $notify[] = ['success', 'Lead status updated successfully.'];
        return back()->withNotify($notify);
    }

    public function resendEmail($id)
    {
        $submission = ActionPlanSubmission::findOrFail($id);

        if (!$submission->pdf_path || !file_exists($submission->pdf_path)) {
            $notify[] = ['error', 'PDF not found — cannot send email.'];
            return back()->withNotify($notify);
        }

        try {
            $businessName = \Illuminate\Support\Str::limit($submission->q1, 80);
            Mail::to($submission->email)->send(new ActionPlanMail($submission->pdf_path, $businessName));
            $submission->update(['email_sent' => true]);
            $notify[] = ['success', 'Action plan email re-sent successfully.'];
        } catch (\Exception $e) {
            $notify[] = ['error', 'Failed to send email: ' . $e->getMessage()];
        }

        return back()->withNotify($notify);
    }

    public function destroy($id)
    {
        $submission = ActionPlanSubmission::findOrFail($id);

        if ($submission->pdf_path && file_exists($submission->pdf_path)) {
            @unlink($submission->pdf_path);
        }

        $submission->delete();

        $notify[] = ['success', 'Submission deleted successfully.'];
        return back()->withNotify($notify);
    }
}
