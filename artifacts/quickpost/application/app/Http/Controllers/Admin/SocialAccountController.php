<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SocialAccount;
use Carbon\Carbon;

class SocialAccountController extends Controller
{
    public function index()
    {
        $pageTitle = 'Social Accounts';
        $accounts = SocialAccount::with(['user', 'platform'])
            ->withCount('posts')
            ->searchable(['user:username', 'profile_name'])
            ->latest()
            ->paginate(getPaginate());

        $now = Carbon::now();
        $soonThreshold = Carbon::now()->addDays(7);

        $expiredCount = SocialAccount::whereNotNull('expired_at')
            ->where('expired_at', '<', $now)
            ->count();

        $expiringSoonCount = SocialAccount::whereNotNull('expired_at')
            ->where('expired_at', '>=', $now)
            ->where('expired_at', '<=', $soonThreshold)
            ->count();

        return view('Admin::social_accounts.index', compact(
            'pageTitle',
            'accounts',
            'expiredCount',
            'expiringSoonCount'
        ));
    }
}
