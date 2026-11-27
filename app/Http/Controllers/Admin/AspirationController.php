<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aspiration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AspirationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Aspiration::latest();

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($category = $request->query('category')) {
            $query->where('category', $category);
        }

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('sender_name', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            });
        }

        $aspirations = $query->paginate(12)->withQueryString();

        return view('admin.aspirations.index', compact('aspirations'));
    }

    public function edit(Aspiration $aspiration): View
    {
        return view('admin.aspirations.edit', compact('aspiration'));
    }

    public function update(Request $request, Aspiration $aspiration): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Aspiration::STATUSES))],
            'admin_response' => ['nullable', 'string', 'max:2000'],
        ]);

        $aspiration->update([
            ...$validated,
            'is_public' => $request->boolean('is_public'),
        ]);

        return redirect()->route('admin.aspirations.index')->with('success', 'Aspirasi Ruang PEKA berhasil ditindaklanjuti.');
    }

    public function destroy(Aspiration $aspiration): RedirectResponse
    {
        $aspiration->delete();

        return redirect()->route('admin.aspirations.index')->with('success', 'Aspirasi berhasil dihapus.');
    }
}
