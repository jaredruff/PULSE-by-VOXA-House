<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\GPTModel;
use App\Models\Plan;
use App\Models\FreePlanFeatureValue;
use App\Models\PlanFeatureRow;
use App\Models\PlanFeatureValue;
use App\Models\Platform;
use App\Models\SocialPlatform;
use App\Models\Subscription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Http;


class PlanController extends Controller
{
    public function index($status = 'all')
    {
        $query = Plan::searchable(['name'])->latest();

        switch ($status) {
            case 'disable':
                $query->where('status', Status::DISABLE);
                break;
            case 'enable':
                $query->where('status', Status::ENABLE);
                break;
            case 'all':
                $query->whereIn('status', [Status::ENABLE, Status::DISABLE]);
                break;
            default:

                break;
        }

        $items = $query->paginate(getPaginate());

        if (request()->ajax()) {
            return response()->json([
                'html' => view('Admin::components.tables.plan_data', compact('items'))->render(),
                'pagination' => $items->hasPages() ? view('Admin::components.pagination', compact('items'))->render() : '',
            ]);
        }

        $pageTitle = ucfirst($status) . ' Plans';
        return view('Admin::plan.index', compact('items', 'pageTitle'));
    }


    public function create()
    {
        $pageTitle    = 'Add New Plan';
        $platforms    = Platform::where('status', Status::ENABLE)->pluck('name', 'id');
        $featureRows  = PlanFeatureRow::orderBy('sort_order')->orderBy('id')->get();
        $featureValues = [];
        return view('admin.plan.create', compact('pageTitle', 'platforms', 'featureRows', 'featureValues'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => [
                'required',
                Rule::unique('plans')->where(function ($query) use ($request) {
                    return $query->where('type', $request->duration_type);
                }),
            ],
            'platform_access'  => ['required', 'exists:platforms,id'],
            'short_description'  => ['required'],
            'price'        => ['required', 'numeric', 'gt:0'],
            'connected_profile' => ['required', 'numeric', 'gte:1'],
            'schedule_post' => ['required', 'numeric', 'gte:1'],
            'type' => ['required', 'in:1,2'],
            'contents' => ['required', 'array', 'min:1'],
        ]);


        $plan = new Plan();
        $plan->name = $request->name;
        $plan->type = $request->type;
        $plan->platform_access = json_encode($request->platform_access);
        $plan->short_description = $request->short_description;
        $plan->price = $request->price;
        $plan->connected_profile = $request->connected_profile;
        $plan->schedule_post = $request->schedule_post;
        $plan->status = Status::ENABLE;
        $plan->schedule_status = $request->schedule_status ? Status::ENABLE : Status::DISABLE;
        $plan->feature_status = $request->feature_status ? Status::ENABLE : Status::DISABLE;

        if ($request->feature_status) {
            $chcekPlan = Plan::where('feature_status', Status::ENABLE)->exists();
            if ($chcekPlan) {
                foreach (Plan::where('feature_status', Status::ENABLE)->get() as $chcek) {
                     $chcek->feature_status = Status::DISABLE;
                     $chcek->save();
                }
            }
        }

        $plan->contents = json_encode($request->contents);
        $plan->save();

        $this->saveFeatureValues($plan->id, $request->input('feature_values', []));

        $notify[] = ['success', 'Plan added successfully'];
        return to_route('admin.plan.index')->withNotify($notify);
    }

    public function edit($id)
    {
        $pageTitle   = 'Update plan';
        $plan        = Plan::findOrFail($id);
        $platforms   = Platform::where('status', Status::ENABLE)->pluck('name', 'id');
        $subscribers = Subscription::with('user')
            ->where('plan_id', $id)
            ->latest()
            ->paginate(getPaginate());

        $featureRows = PlanFeatureRow::orderBy('sort_order')->orderBy('id')->get();
        $featureValues = PlanFeatureValue::where('plan_id', $id)
            ->get()
            ->keyBy('feature_row_id')
            ->map(fn($v) => ['value_type' => $v->value_type, 'text_value' => $v->text_value])
            ->toArray();

        return view('admin.plan.edit', compact('pageTitle', 'plan', 'platforms', 'subscribers', 'featureRows', 'featureValues'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => [
                'required',
                Rule::unique('plans')->where(function ($query) use ($request) {
                    return $query->where('type', $request->duration_type);
                })->ignore($id),
            ],
            'platform_access'  => ['required', 'exists:platforms,id'],
            'short_description'  => ['required'],
            'price'        => ['required', 'numeric', 'gt:0'],
            'connected_profile' => ['required', 'numeric', 'gte:1'],
            'schedule_post' => ['required', 'numeric', 'gte:1'],
            'type' => ['required', 'in:1,2'],
            'contents' => ['required', 'array', 'min:1'],
        ]);



        $plan = Plan::findOrFail($id);
        $plan->name = $request->name;
        $plan->type = $request->type;
        $plan->platform_access = json_encode($request->platform_access);
        $plan->short_description = $request->short_description;
        $plan->price = $request->price;
        $plan->connected_profile = $request->connected_profile;
        $plan->schedule_post = $request->schedule_post;
        $plan->feature_status = $request->feature_status ? Status::ENABLE : Status::DISABLE;
        $plan->schedule_status = $request->schedule_status ? Status::ENABLE : Status::DISABLE;

        if ($request->feature_status) {
            $chcekPlan = Plan::where('feature_status', Status::ENABLE)->exists();
            if ($chcekPlan) {
                foreach (Plan::where('feature_status', Status::ENABLE)->get() as $chcek) {
                     $chcek->feature_status = Status::DISABLE;
                     $chcek->save();
                }
            }
        }

        $plan->contents = json_encode($request->contents);
        $plan->save();

        $this->saveFeatureValues($plan->id, $request->input('feature_values', []));

        $notificationMessage = trans('Subscription package updated successfully');
        $notify[] = ['success', $notificationMessage];
        return to_route('admin.plan.index')->withNotify($notify);
    }

    public function editFreePlanFeatures()
    {
        $pageTitle   = 'Free Plan — Comparison Table Features';
        $featureRows = PlanFeatureRow::orderBy('sort_order')->orderBy('id')->get();
        $featureValues = FreePlanFeatureValue::all()
            ->keyBy('feature_row_id')
            ->map(fn($v) => ['value_type' => $v->value_type, 'text_value' => $v->text_value])
            ->toArray();

        return view('admin.plan.free_features', compact('pageTitle', 'featureRows', 'featureValues'));
    }

    public function updateFreePlanFeatures(Request $request)
    {
        $submitted = $request->input('feature_values', []);

        foreach ($submitted as $featureRowId => $data) {
            $type      = in_array($data['value_type'] ?? '', ['check', 'cross', 'text']) ? $data['value_type'] : 'cross';
            $textValue = $type === 'text' ? ($data['text_value'] ?? null) : null;

            FreePlanFeatureValue::updateOrCreate(
                ['feature_row_id' => (int) $featureRowId],
                ['value_type' => $type, 'text_value' => $textValue]
            );
        }

        $notify[] = ['success', 'Free plan features updated successfully'];
        return back()->withNotify($notify);
    }

    protected function saveFeatureValues(int $planId, array $featureValues): void
    {
        foreach ($featureValues as $featureRowId => $data) {
            $type      = in_array($data['value_type'] ?? '', ['check', 'cross', 'text']) ? $data['value_type'] : 'cross';
            $textValue = $type === 'text' ? ($data['text_value'] ?? null) : null;

            PlanFeatureValue::updateOrCreate(
                ['plan_id' => $planId, 'feature_row_id' => (int) $featureRowId],
                ['value_type' => $type, 'text_value' => $textValue]
            );
        }
    }

    public function status($id)
    {
        $plan = Plan::findOrFail($id);
        $plan->status = $plan->status == Status::ENABLE ? Status::DISABLE : Status::ENABLE;
        $plan->save();

        $notify[] = ['success', 'Status updated successfully'];
        return to_route('admin.plan.index')->withNotify($notify);
    }

    public function subscriptions()
    {
        $pageTitle = 'Subscriptions';
        $subscriptions = Subscription::searchable(['plan:name', 'user:username', 'user:firstname', 'user:lastname'])->with(['plan', 'user'])->latest()->paginate(getPaginate());
        return view('Admin::plan.subscriptions', compact('pageTitle', 'subscriptions'));
    }

    public function extendSubscription(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:3650',
            'unit'     => 'required|in:days,weeks,months,years',
        ]);

        $subscription = Subscription::with('user')->findOrFail($id);

        $base = ($subscription->expired_at && Carbon::parse($subscription->expired_at)->isFuture())
            ? Carbon::parse($subscription->expired_at)
            : now();

        $qty = (int) $request->quantity;
        $newExpiry = match($request->unit) {
            'days'   => (clone $base)->addDays($qty),
            'weeks'  => (clone $base)->addWeeks($qty),
            'months' => (clone $base)->addMonths($qty),
            'years'  => (clone $base)->addYears($qty),
        };

        $subscription->expired_at = $newExpiry;
        $subscription->status = Status::SUBSCRIPTION_RUNNING;
        $subscription->save();

        $user = $subscription->user;
        if ($user && $user->plan_id == $subscription->plan_id) {
            $user->expired_at = $newExpiry;
            $user->save();
        }

        $notify[] = ['success', 'Subscription extended successfully'];
        return back()->withNotify($notify);
    }

    public function subscriptionStatus($id)
    {
        $subscription = Subscription::with('user')->findOrFail($id);

        if ($subscription->status == Status::SUBSCRIPTION_RUNNING) {
            $subscription->status = Status::SUBSCRIPTION_EXPIRED;
        } else {
            $subscription->status = Status::SUBSCRIPTION_RUNNING;
        }
        $subscription->save();

        $user = $subscription->user;
        if ($user && $user->plan_id == $subscription->plan_id) {
            if ($subscription->status == Status::SUBSCRIPTION_EXPIRED) {
                $user->expired_at = now()->subSecond();
            } else {
                $user->expired_at = $subscription->expired_at;
            }
            $user->save();
        }

        $notify[] = ['success', 'Status updated successfully'];
        return back()->withNotify($notify);
    }

}
