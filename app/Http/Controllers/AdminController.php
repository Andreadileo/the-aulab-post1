<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use App\Models\WorkRequest;

class AdminController extends Controller
{
    public function dashboard()
    {
        $articleStats = [
            'total'    => Post::count(),
            'pending'  => Post::whereNull('is_accepted')->count(),
            'approved' => Post::where('is_accepted', true)->count(),
            'rejected' => Post::where('is_accepted', false)->count(),
        ];

        $systemStats = [
            'users'      => User::count(),
            'categories' => Category::count(),
            'tags'       => Tag::count(),
        ];

        $workRequestStats = [
            'pending'  => WorkRequest::where('status', WorkRequest::STATUS_PENDING)->count(),
            'accepted' => WorkRequest::where('status', WorkRequest::STATUS_ACCEPTED)->count(),
            'rejected' => WorkRequest::where('status', WorkRequest::STATUS_REJECTED)->count(),
        ];

        $latestPendingArticles = Post::whereNull('is_accepted')
            ->with(['user'])
            ->latest()
            ->take(5)
            ->get();

        $latestWorkRequests = WorkRequest::where('status', WorkRequest::STATUS_PENDING)
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'articleStats',
            'systemStats',
            'workRequestStats',
            'latestPendingArticles',
            'latestWorkRequests'
        ));
    }
}
