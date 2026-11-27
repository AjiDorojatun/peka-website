<?php

namespace App\Http\Controllers;

use App\Models\Aspiration;
use App\Models\Event;
use App\Models\Program;
use App\Models\UmkmPartner;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommunityController extends Controller
{
    public function ruangPeka(Request $request): View
    {
        $query = Aspiration::where('is_public', true);

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('business_name', 'like', "%{$search}%");
            });
        }

        if ($category = $request->query('category')) {
            $query->where('category', $category);
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $sort = $request->query('sort', 'top');
        if ($sort === 'latest') {
            $query->latest();
        } else {
            $query->orderByDesc('upvotes')->latest();
        }

        $aspirations = $query->paginate(9)->withQueryString();

        $statusCounts = [
            'total' => Aspiration::where('is_public', true)->count(),
            'dalam_aksi' => Aspiration::where('is_public', true)->where('status', 'dalam_aksi')->count(),
            'selesai' => Aspiration::where('is_public', true)->where('status', 'selesai')->count(),
        ];

        return view('community.ruang-peka', compact('aspirations', 'statusCounts'));
    }

    public function umkmDirectory(Request $request): View
    {
        $query = UmkmPartner::with('program')->whereIn('status', ['verified', 'featured']);

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('business_name', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($sector = $request->query('sector')) {
            $query->where('sector', $sector);
        }

        if ($scale = $request->query('scale')) {
            $query->where('business_scale', $scale);
        }

        if ($programId = $request->query('program_id')) {
            $query->where('program_id', $programId);
        }

        $partners = $query->orderByRaw("CASE WHEN status = 'featured' THEN 0 ELSE 1 END")
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $programs = Program::where('is_active', true)->orderBy('sort_order')->get();
        $events = Event::with('program')
            ->where('is_published', true)
            ->orderBy('event_date')
            ->get();

        return view('community.umkm-directory', compact('partners', 'programs', 'events'));
    }
}
