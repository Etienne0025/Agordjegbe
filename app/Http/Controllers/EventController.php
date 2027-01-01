<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $events = $request->user()->events()->withCount('guests')->latest()->get();

        return view('events.index', compact('events'));
    }

    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules() + ['link_mode' => 'required|in:shared,personal']);

        $request->user()->events()->create($this->prepare($request, $data));

        return redirect()->route('events.index')->with('success', 'Événement créé.');
    }

    public function show(Request $request, Event $event)
    {
        abort_unless($event->user_id === $request->user()->id, 403);

        $guests = $event->guests()->latest()->get();

        return view('events.show', compact('event', 'guests'));
    }

    public function edit(Request $request, Event $event)
    {
        abort_unless($event->user_id === $request->user()->id, 403);

        return view('events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        abort_unless($event->user_id === $request->user()->id, 403);

        $data = $request->validate($this->rules());
        $old = $event->files();
        $event->update($this->prepare($request, $data, $event));

        // Effacer les anciennes photos remplacées
        Storage::disk('public')->delete(array_values(array_diff($old, $event->files())));

        return redirect()->route('events.show', $event)->with('success', 'Événement modifié.');
    }

    public function destroy(Request $request, Event $event)
    {
        abort_unless($event->user_id === $request->user()->id, 403);

        // Supprimer aussi les photos des invités
        Storage::disk('public')->delete(array_merge($event->files(), $event->guests()->whereNotNull('photo_path')->pluck('photo_path')->all()));
        $event->delete();

        return redirect()->route('events.index')->with('success', 'Événement supprimé.');
    }

    private function rules(): array
    {
        return [
            'type' => 'required|in:mariage,anniversaire,bapteme,deuil,autre',
            'title' => 'required|string|max:150',
            'starts_at' => 'required|date|after:now',
            'location' => 'required|string|max:255',
            'max_guests' => 'nullable|integer|min:1',
            'rsvp_deadline' => 'nullable|date|before_or_equal:starts_at',
            'person1_name' => 'nullable|string|max:80',
            'person2_name' => 'nullable|string|max:80',
            'person1_photo' => 'nullable|image|max:2048',
            'person2_photo' => 'nullable|image|max:2048',
            'card_image' => 'nullable|image|max:2048',
            'cover_photo' => 'nullable|image|max:2048',
            'age' => 'nullable|integer|min:1|max:130',
            'template' => 'required|in:'.implode(',', \App\Support\Templates::keys()),
            'story' => 'nullable|string|max:1000',
            'program' => 'nullable|string|max:1000',
            'dress_code' => 'nullable|string|max:150',
            'person1_family' => 'nullable|string|max:150',
            'person2_family' => 'nullable|string|max:150',
            'contacts' => 'nullable|string|max:150',
            'color_main' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'color_accent' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'ceremonies' => 'nullable|array|max:6',
            'ceremonies.*.title' => 'nullable|string|max:80',
            'ceremonies.*.date' => 'nullable|required_with:ceremonies.*.title|date',
            'ceremonies.*.place' => 'nullable|string|max:300',
        ];
    }

    private function prepare(Request $request, array $data, ?Event $event = null): array
    {
        $data['requires_approval'] = $request->boolean('requires_approval');

        foreach (['person1_photo', 'person2_photo', 'card_image', 'cover_photo'] as $field) {
            unset($data[$field]);

            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store('events', 'public');
            }
        }

        // Ne garder que les cérémonies remplies
        $data['ceremonies'] = collect($data['ceremonies'] ?? [])
            ->filter(fn ($c) => filled($c['date'] ?? null))
            ->map(fn ($c) => array_merge($c, ['title' => ($c['title'] ?? null) ?: 'Cérémonie']))
            ->values()
            ->all();

        // Pas de familles pour ces types
        if (in_array($data['type'], ['anniversaire', 'autre'])) {
            $data['person1_family'] = null;
        }

        $data['template'] = \App\Support\Templates::resolve($data['type'], $data['template']);

        // Une seule personne en dehors du mariage
        if ($data['type'] !== 'mariage') {
            $data['person2_name'] = null;
            $data['person2_photo'] = null;
            $data['person2_family'] = null;
        }

        return $data;
    }
}
