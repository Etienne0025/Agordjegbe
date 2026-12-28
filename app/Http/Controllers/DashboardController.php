<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $guests = Guest::whereHas('event', fn ($q) => $q->where('user_id', $user->id));

        $stats = [
            ['🎉', 'Événements', $user->events()->count()],
            ['👥', 'Invités', (clone $guests)->count()],
            ['✅', 'Confirmés', (clone $guests)->where('status', 'confirmed')->count()],
            ['⏳', 'À valider', (clone $guests)->where('status', 'pending')->count()],
        ];

        $upcoming = $user->events()
            ->where('starts_at', '>=', now())
            ->withCount('guests')
            ->orderBy('starts_at')
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'upcoming'));
    }
}
