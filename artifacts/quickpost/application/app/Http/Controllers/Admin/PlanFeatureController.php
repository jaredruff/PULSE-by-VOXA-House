<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PlanFeatureRow;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PlanFeatureController extends Controller
{
    public function index()
    {
        $pageTitle = 'Comparison Feature Rows';
        $features  = PlanFeatureRow::orderBy('sort_order')->orderBy('id')->get();
        return view('Admin::plan.features', compact('pageTitle', 'features'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'label'      => 'required|string|max:120',
            'feature_key' => 'nullable|string|max:80|alpha_dash',
            'sort_order' => 'nullable|integer|min:0|max:9999',
        ]);

        $key = $request->feature_key
            ? Str::slug($request->feature_key, '_')
            : Str::slug($request->label, '_');

        if (PlanFeatureRow::where('feature_key', $key)->exists()) {
            $key = $key . '_' . time();
        }

        $nextOrder = (PlanFeatureRow::max('sort_order') ?? -1) + 1;

        PlanFeatureRow::create([
            'label'       => trim($request->label),
            'feature_key' => $key,
            'sort_order'  => $nextOrder,
            'is_active'   => 1,
        ]);

        $notify[] = ['success', 'Feature row added successfully'];
        return back()->withNotify($notify);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'label'      => 'required|string|max:120',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'is_active'  => 'nullable',
        ]);

        $feature = PlanFeatureRow::findOrFail($id);
        $feature->label      = trim($request->label);
        $feature->sort_order = $request->sort_order ?? 0;
        $feature->is_active  = $request->has('is_active') ? 1 : 0;
        $feature->save();

        $notify[] = ['success', 'Feature row updated successfully'];
        return back()->withNotify($notify);
    }

    public function destroy($id)
    {
        $feature = PlanFeatureRow::findOrFail($id);
        $feature->delete();

        $notify[] = ['success', 'Feature row deleted successfully'];
        return back()->withNotify($notify);
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:plan_feature_rows,id',
        ]);

        foreach ($request->ids as $position => $id) {
            PlanFeatureRow::where('id', $id)->update(['sort_order' => $position]);
        }

        return response()->json(['success' => true]);
    }
}
