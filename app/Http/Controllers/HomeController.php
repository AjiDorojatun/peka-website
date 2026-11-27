<?php

namespace App\Http\Controllers;

use App\Models\Aspiration;
use App\Models\Event;
use App\Models\Post;
use App\Models\Program;
use App\Models\SiteProfile;
use App\Models\UmkmPartner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $profiles = SiteProfile::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->keyBy('key');

        $programs = Program::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $featuredPost = Post::published()
            ->where('is_featured', true)
            ->latest('published_at')
            ->first();

        $latestPosts = Post::published()
            ->when($featuredPost, fn ($q) => $q->where('id', '!=', $featuredPost->id))
            ->latest('published_at')
            ->take(3)
            ->get();

        $aspirations = Aspiration::where('is_public', true)
            ->orderByDesc('upvotes')
            ->latest()
            ->take(4)
            ->get();

        $partners = UmkmPartner::with('program')
            ->whereIn('status', ['verified', 'featured'])
            ->orderByRaw("CASE WHEN status = 'featured' THEN 0 ELSE 1 END")
            ->latest()
            ->take(6)
            ->get();

        $events = Event::with('program')
            ->where('is_published', true)
            ->where('event_date', '>=', now()->subDay())
            ->orderBy('event_date')
            ->take(3)
            ->get();

        $stats = [
            'programs' => $programs->count(),
            'partners' => UmkmPartner::whereIn('status', ['verified', 'featured'])->count(),
            'aspirations' => Aspiration::count(),
            'posts' => Post::published()->count(),
        ];

        return view('home', compact(
            'profiles',
            'programs',
            'featuredPost',
            'latestPosts',
            'aspirations',
            'partners',
            'events',
            'stats'
        ));
    }

    public function submitAspiration(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'sender_name' => ['required', 'string', 'max:120'],
            'business_name' => ['nullable', 'string', 'max:150'],
            'business_type' => ['required', 'string', 'max:60'],
            'city' => ['required', 'string', 'max:100'],
            'contact_whatsapp' => ['nullable', 'string', 'max:30'],
            'category' => ['required', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        $aspiration = Aspiration::create([
            ...$validated,
            'status' => 'baru',
            'is_public' => true,
            'upvotes' => 1,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Aspirasimu berhasil masuk ke Ruang PEKA! Tim kami akan segera meninjaunya.',
                'aspiration' => $aspiration,
            ], 201);
        }

        return back()->with('aspiration_success', 'Terima kasih! Aspirasimu telah tercatat di Ruang PEKA dan siap ditindaklanjuti menjadi aksi.');
    }

    public function upvoteAspiration(Request $request, Aspiration $aspiration): JsonResponse|RedirectResponse
    {
        $upvoted = $request->session()->get('upvoted_aspirations', []);

        if (! in_array($aspiration->id, $upvoted, true)) {
            $aspiration->increment('upvotes');
            $upvoted[] = $aspiration->id;
            $request->session()->put('upvoted_aspirations', $upvoted);
            $alreadyUpvoted = false;
        } else {
            $alreadyUpvoted = true;
        }

        $aspiration->refresh();

        if ($request->expectsJson()) {
            return response()->json([
                'upvotes' => $aspiration->upvotes,
                'alreadyUpvoted' => $alreadyUpvoted,
            ]);
        }

        return back();
    }

    public function registerPartner(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'program_id' => ['nullable', 'exists:programs,id'],
            'business_name' => ['required', 'string', 'max:150'],
            'owner_name' => ['required', 'string', 'max:120'],
            'business_scale' => ['required', 'string', 'max:40'],
            'sector' => ['required', 'string', 'max:80'],
            'city' => ['required', 'string', 'max:100'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'instagram_or_web' => ['nullable', 'string', 'max:150'],
            'description' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        $partner = UmkmPartner::create([
            ...$validated,
            'status' => 'pending',
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Pendaftaran mitra UMKM berhasil dikirim! Tim PEKA akan memverifikasi profil usahamu.',
                'partner' => $partner,
            ], 201);
        }

        return back()->with('partner_success', 'Keren! Profil usahamu sudah terdaftar dan sedang dalam antrean verifikasi tim PEKA.');
    }
}
