<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class AnalyticsController extends Controller
{
    public function analyticsView()
    {

        $user = Auth::user();

        if($user->pages_id == null && $user->account_token_fb == null && $user->account_id == null && $user->access_token_ig == null){
            return back()->with('error', 'Please connect your social media accounts first.');
        }

        $pageId = $user->pages_id;;
        $accessToken = $user->account_token_fb;;
        $accountId = $user->account_id;;
        $accessTokenInstagram = $user->access_token_ig;;

        $url = 'https://graph.facebook.com/v16.0/' . $accountId . '/insights';

        $response = Http::get($url, [
            'metric' => 'impressions,reach,likes,comments,shares,saves,profile_views',
            'metric_type' => 'total_value',
            'period' => 'day',
            'access_token' => $accessTokenInstagram,
        ]);

        $insights = $response->json();

        return view('analytics', compact('insights'));

    }
}
