<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class CheckInController extends Controller
{
    public function index(Request $request, Event $event)
    {
        abort_unless($event->user_id === $request->user()->id, 403);

        return view('events.scan', ['event' => $event] + $this->counts($event));
    }

    public function store(Request $request, Event $event)
    {
        abort_unless($event->user_id === $request->user()->id, 403);

        // Le QR code contient le code complet, la saisie manuelle les 8 premiers caractères
        $data = $request->validate(['token' => ['required', 'string', 'regex:/^[0-9a-fA-F-]{8,36}$/']]);
        $matches = $event->guests()->where('token', 'like', strtolower($data['token']).'%')->limit(2)->get();

        if ($matches->count() !== 1) {
            return response()->json(['ok' => false, 'message' => 'Badge inconnu'] + $this->counts($event));
        }

        $guest = $matches->first();
        $name = "{$guest->first_name} {$guest->last_name}";
        $photo = $guest->photo_path ? '/storage/'.$guest->photo_path : null;

        if ($guest->status !== 'confirmed') {
            return response()->json(['ok' => false, 'message' => "$name : non validé", 'photo' => $photo] + $this->counts($event));
        }

        // Une seule entrée, même si deux téléphones scannent en même temps
        $ok = $event->guests()->whereKey($guest->id)->whereNull('checked_in_at')
            ->update(['checked_in_at' => now()]);

        return response()->json([
            'ok' => (bool) $ok,
            'message' => $ok ? "Bienvenue $name" : "$name est déjà entré",
            'photo' => $photo,
        ] + $this->counts($event));
    }

    private function counts(Event $event): array
    {
        return [
            'entered' => $event->guests()->whereNotNull('checked_in_at')->count(),
            'expected' => $event->guests()->where('status', 'confirmed')->count(),
        ];
    }
}
