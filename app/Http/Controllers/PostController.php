<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Post;

class PostController extends Controller
{
    public function postView()
    {
        $user = Auth::user();
        if($user->pages_id == null && $user->account_token_fb == null && $user->account_id == null && $user->access_token_ig == null){
            return back()->with('error', 'Please connect your social media accounts first.');
        }
        return view('post');
    }

    public function search(Request $request)
    {
        $query = $request->input('search');
        $posts = Post::where('user_id', auth()->id())
                    ->where(function($q) use ($query) {
                        $q->where('caption', 'like', '%' . $query . '%');
                    })
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('post', ['posts' => $posts]);
    }

    public function filter(Request $request)
    {
        $filter = $request->input('filter');
        $posts = Post::where('user_id', auth()->id());

        switch ($filter) {
            case 'today':
                $posts->whereDate('created_at', '>=', now()->subDay());
                break;
            case 'this_week':
                $posts->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                break;
            case 'this_month':
                $posts->whereMonth('created_at', now()->month)
                      ->whereYear('created_at', now()->year);
                break;
            case 'this_year':
                $posts->whereYear('created_at', now()->year);
                break;
        }

        return view('post', ['posts' => $posts->orderBy('created_at', 'desc')->get(), 'filter' => $filter]);
    }



}
