<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ActionPlanController extends Controller
{
    public function landing()
    {
        $pageTitle = 'Social Media Action Plan';
        return view('Template::action_plan', compact('pageTitle'));
    }

    public function submit(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|max:255',
            'q1'    => 'required|string|max:2000',
            'q2'    => 'required|string|max:2000',
            'q3'    => 'required|string|max:2000',
            'q4'    => 'required|string|max:2000',
            'q5'    => 'required|string|max:2000',
        ]);

        \App\Models\ActionPlanSubmission::create($data);

        return response()->json(['status' => 'ok', 'email' => $data['email']]);
    }
}
