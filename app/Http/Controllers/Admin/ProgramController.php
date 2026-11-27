<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(): View
    {
        $programs = Program::orderBy('sort_order')->latest()->get();

        return view('admin.programs.index', compact('programs'));
    }

    public function create(): View
    {
        return view('admin.programs.form', ['program' => new Program(['is_active' => true, 'accent_color' => 'blue', 'sort_order' => 5])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProgram($request);
        $data['slug'] = $this->uniqueSlug($data['name']);
        Program::create($data);

        return redirect()->route('admin.programs.index')->with('success', 'Program Gerakan PEKA berhasil ditambahkan.');
    }

    public function edit(Program $program): View
    {
        return view('admin.programs.form', compact('program'));
    }

    public function update(Request $request, Program $program): RedirectResponse
    {
        $data = $this->validateProgram($request);
        $data['slug'] = $this->uniqueSlug($data['name'], $program->id);
        $program->update($data);

        return redirect()->route('admin.programs.index')->with('success', 'Program Gerakan PEKA berhasil diperbarui.');
    }

    public function destroy(Program $program): RedirectResponse
    {
        $program->delete();

        return redirect()->route('admin.programs.index')->with('success', 'Program berhasil dihapus.');
    }

    private function validateProgram(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'badge' => ['nullable', 'string', 'max:80'],
            'tagline' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'benefits_text' => ['nullable', 'string'],
            'target_audience' => ['nullable', 'string', 'max:255'],
            'icon' => ['required', Rule::in(['cpu', 'shopping-bag', 'academic-cap', 'users', 'sparkles'])],
            'accent_color' => ['required', Rule::in(['blue', 'yellow', 'cyan', 'indigo'])],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        $benefits = collect(preg_split('/\r\n|\r|\n/', (string) ($validated['benefits_text'] ?? '')))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();

        unset($validated['benefits_text']);
        $validated['benefits'] = $benefits;
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'program-peka';
        $slug = $base;
        $counter = 1;

        while (
            Program::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
