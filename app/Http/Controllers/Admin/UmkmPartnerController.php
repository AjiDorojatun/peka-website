<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\UmkmPartner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UmkmPartnerController extends Controller
{
    public function index(Request $request): View
    {
        $query = UmkmPartner::with('program')->latest();

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($sector = $request->query('sector')) {
            $query->where('sector', $sector);
        }

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('business_name', 'like', "%{$search}%")
                    ->orWhere('owner_name', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            });
        }

        $partners = $query->paginate(12)->withQueryString();

        return view('admin.partners.index', compact('partners'));
    }

    public function create(): View
    {
        $programs = Program::orderBy('sort_order')->get();

        return view('admin.partners.form', [
            'partner' => new UmkmPartner(['status' => 'verified']),
            'programs' => $programs,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        UmkmPartner::create($this->validatePartner($request));

        return redirect()->route('admin.partners.index')->with('success', 'Mitra UMKM berhasil ditambahkan.');
    }

    public function edit(UmkmPartner $partner): View
    {
        $programs = Program::orderBy('sort_order')->get();

        return view('admin.partners.form', compact('partner', 'programs'));
    }

    public function update(Request $request, UmkmPartner $partner): RedirectResponse
    {
        $partner->update($this->validatePartner($request));

        return redirect()->route('admin.partners.index')->with('success', 'Data Mitra UMKM berhasil diperbarui.');
    }

    public function destroy(UmkmPartner $partner): RedirectResponse
    {
        $partner->delete();

        return redirect()->route('admin.partners.index')->with('success', 'Mitra UMKM berhasil dihapus.');
    }

    private function validatePartner(Request $request): array
    {
        return $request->validate([
            'program_id' => ['nullable', 'exists:programs,id'],
            'business_name' => ['required', 'string', 'max:150'],
            'owner_name' => ['required', 'string', 'max:120'],
            'business_scale' => ['required', Rule::in(UmkmPartner::SCALES)],
            'sector' => ['required', Rule::in(UmkmPartner::SECTORS)],
            'city' => ['required', 'string', 'max:100'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'instagram_or_web' => ['nullable', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:1000'],
            'status' => ['required', Rule::in(array_keys(UmkmPartner::STATUSES))],
        ]);
    }
}
