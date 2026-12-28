<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Guest;
use Illuminate\Http\Request;

class InvitationController extends Controller
{
    public function shared(Event $event)
    {
        abort_unless($event->link_mode === 'shared', 404);

        return view('invitations.show', compact('event'));
    }

    public function add(Request $request, Event $event)
    {
        abort_unless($event->user_id === $request->user()->id, 403);
        abort_unless($event->link_mode === 'personal', 404);

        $data = $request->validate([
            'last_name' => 'required|string|max:60',
            'first_name' => 'required|string|max:60',
        ]);

        if ($event->max_guests && $event->guests()->count() >= $event->max_guests) {
            return back()->withErrors(['last_name' => 'Il n\'y a plus de places.']);
        }

        $event->guests()->create($data + ['status' => 'invited']);

        return back()->with('success', 'Invité ajouté.');
    }

    public function personal(Guest $guest)
    {
        if ($guest->status !== 'invited') {
            return redirect()->route('badge.show', $guest);
        }

        return view('invitations.personal', ['guest' => $guest, 'event' => $guest->event]);
    }

    public function respond(Request $request, Guest $guest)
    {
        if ($guest->status !== 'invited') {
            return redirect()->route('badge.show', $guest);
        }

        $request->validate(['photo' => 'required|image|max:2048']);
        $event = $guest->event;

        if ($event->rsvp_deadline?->isPast()) {
            return back()->withErrors(['photo' => 'Les inscriptions sont closes.']);
        }

        $guest->update([
            'photo_path' => $request->file('photo')->store('guests', 'public'),
            'status' => $event->requires_approval ? 'pending' : 'confirmed',
        ]);

        return redirect()->route('badge.show', $guest);
    }
}
