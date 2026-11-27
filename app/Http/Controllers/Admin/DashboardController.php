<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aspiration;
use App\Models\Event;
use App\Models\Post;
use App\Models\Program;
use App\Models\SiteProfile;
use App\Models\UmkmPartner;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'posts_total' => Post::count(),
            'posts_published' => Post::published()->count(),
            'posts_views' => Post::sum('views_count'),
            'programs_active' => Program::where('is_active', true)->count(),
            'aspirations_total' => Aspiration::count(),
            'aspirations_new' => Aspiration::where('status', 'baru')->count(),
            'partners_total' => UmkmPartner::count(),
            'partners_pending' => UmkmPartner::where('status', 'pending')->count(),
            'events_total' => Event::count(),
            'profiles_total' => SiteProfile::count(),
        ];

        $recentAspirations = Aspiration::latest()->take(5)->get();
        $pendingPartners = UmkmPartner::with('program')->where('status', 'pending')->latest()->take(5)->get();
        $recentPosts = Post::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentAspirations', 'pendingPartners', 'recentPosts'));
    }
}
