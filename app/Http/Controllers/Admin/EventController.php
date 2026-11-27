<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::with('program')->orderBy('event_date')->paginate(10);

        return view('admin.events.index', compact('events'));
    }

    public function create(): View
    {
        $programs = Program::orderBy('sort_order')->get();

        return view('admin.events.form', [
            'event' => new Event(['is_published' => true, 'event_date' => now()->addDays(7)]),
            'programs' => $programs,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateEvent($request);
        $data['slug'] = $this->uniqueSlug($data['title']);
        Event::create($data);

        return redirect()->route('admin.events.index')->with('success', 'Agenda kegiatan PEKA berhasil ditambahkan.');
    }

    public function edit(Event $event): View
    {
        $programs = Program::orderBy('sort_order')->get();

        return view('admin.events.form', compact('event', 'programs'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $data = $this->validateEvent($request);
        $data['slug'] = $this->uniqueSlug($data['title'], $event->id);
        $event->update($data);

        return redirect()->route('admin.events.index')->with('success', 'Agenda kegiatan PEKA berhasil diperbarui.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return redirect()->route('admin.events.index')->with('success', 'Agenda kegiatan berhasil dihapus.');
    }

    private function validateEvent(Request $request): array
    {
        $validated = $request->validate([
            'program_id' => ['nullable', 'exists:programs,id'],
            'title' => ['required', 'string', 'max:200'],
            'event_type' => ['required', Rule::in(Event::TYPES)],
            'location' => ['required', 'string', 'max:200'],
            'event_date' => ['required', 'date'],
            'quota' => ['nullable', 'integer', 'min:1'],
            'description' => ['required', 'string'],
            'registration_link' => ['nullable', 'string', 'max:255'],
        ]);

        $validated['is_published'] = $request->boolean('is_published');

        return $validated;
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'agenda-peka';
        $slug = $base;
        $counter = 1;

        while (
            Event::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
