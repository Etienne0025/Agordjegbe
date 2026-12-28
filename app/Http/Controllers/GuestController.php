<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Guest;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GuestController extends Controller
{
    public function store(Request $request, Event $event)
    {
        abort_unless($event->link_mode === 'shared', 404);

        $data = $request->validate([
            'last_name' => 'required|string|max:60',
            'first_name' => 'required|string|max:60',
            'photo' => 'required|image|max:2048',
        ]);

        if ($event->rsvp_deadline?->isPast()) {
            return back()->withErrors(['photo' => 'Les inscriptions sont closes.']);
        }

        if ($event->max_guests && $event->guests()->count() >= $event->max_guests) {
            return back()->withErrors(['photo' => 'Il n\'y a plus de places.']);
        }

        $guest = $event->guests()->create([
            'last_name' => $data['last_name'],
            'first_name' => $data['first_name'],
            'photo_path' => $request->file('photo')->store('guests', 'public'),
            'status' => $event->requires_approval ? 'pending' : 'confirmed',
        ]);

        return redirect()->route('badge.show', $guest);
    }

    public function badge(Guest $guest)
    {
        $writer = new Writer(new ImageRenderer(new RendererStyle(200, 1), new SvgImageBackEnd()));
        $qr = 'data:image/svg+xml;base64,'.base64_encode($writer->writeString($guest->token));

        return view('invitations.badge', compact('guest', 'qr'));
    }

    public function approve(Request $request, Event $event, Guest $guest)
    {
        abort_unless($event->user_id === $request->user()->id, 403);

        $guest->update(['status' => 'confirmed']);

        return back()->with('success', 'Invité validé.');
    }

    public function destroy(Request $request, Event $event, Guest $guest)
    {
        abort_unless($event->user_id === $request->user()->id, 403);

        if ($guest->photo_path) {
            Storage::disk('public')->delete($guest->photo_path);
        }

        $guest->delete();

        return back()->with('success', 'Invité supprimé.');
    }
}
