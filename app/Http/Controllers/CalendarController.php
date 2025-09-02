<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Post;
use Carbon\Carbon;

class CalendarController extends Controller
{
    public function calendarView()
    {
        $user = Auth::user();
        if($user->pages_id == null && $user->account_token_fb == null && $user->account_id == null && $user->access_token_ig == null){
            return back()->with('error', 'Please connect your social media accounts first.');
        }
        return view('calendar');
    }

    public function searchPosts(Request $request) {
        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);

        $posts = Post::whereBetween('created_at', [$startDate, $endDate])->get();

        return view('your-view', compact('posts'));
    }

    public function getPostsForWeek(Request $request)
    {
        // if (!auth()->check()) {
        //     return response()->json(['message' => 'User not authenticated'], 401);
        // }

        $userId = $request->query('user_id');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        // Ensure the end date is set to the end of the day (23:59:59)
        $endDate = Carbon::parse($endDate)->endOfDay();

        $posts = Post::whereBetween('created_at', [$startDate, $endDate])
                     ->where('user_id', $userId)
                     ->orderBy('created_at', 'desc')
                     ->get();

        return response()->json($posts);
    }
}
