<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class VideoController extends Controller
{
    public function __invoke(Request $request, Event $event)
    {
        abort_unless($event->user_id === $request->user()->id, 403);

        $data = self::data($event);

        return view('events.video', compact('event', 'data'));
    }

    // Les informations de l'animation, pour la vidéo et pour la page du lien
    public static function data(Event $event): array
    {
        $date = fn ($d) => ucfirst($d->locale('fr')->translatedFormat('l j F Y')).' à '.$d->format('H\hi');

        // Les mois à afficher, avec les jours à marquer
        $months = collect($event->ceremonies)
            ->map(fn ($c) => Carbon::parse($c['date']))
            ->push($event->starts_at)
            ->sort()
            ->groupBy(fn ($d) => $d->format('Y-m'))
            ->map(fn ($days) => [
                'label' => ucfirst($days->first()->locale('fr')->translatedFormat('F Y')),
                'offset' => $days->first()->copy()->startOfMonth()->dayOfWeek,
                'count' => $days->first()->daysInMonth,
                'marked' => $days->map(fn ($d) => $d->day)->unique()->values()->all(),
            ])
            ->values()
            ->all();

        $data = [
            'months' => $months,
            'type' => $event->type,
            'age' => $event->age,
            'cover' => $event->cover_photo ? '/storage/'.$event->cover_photo : null,
            'dress' => (string) $event->dress_code,
            'story' => (string) $event->story,
            'day' => ucfirst($date($event->starts_at)),
            'deadline' => $event->rsvp_deadline ? $event->rsvp_deadline->locale('fr')->translatedFormat('j F Y') : '',
            'theme' => $event->theme(),
            'main' => $event->mainColor(),
            'accent' => $event->accentColor(),
            'names' => $event->honorees(),
            'photos' => array_map(fn ($p) => '/storage/'.$p, $event->photos()),
            'ceremonies' => collect($event->ceremonies)->sortBy('date')->values()->map(fn ($c) => [
                'title' => $c['title'],
                'date' => $date(Carbon::parse($c['date'])),
                'place' => $c['place'] ?? '',
            ])->all() ?: [['title' => $event->title, 'date' => $date($event->starts_at), 'place' => $event->location]],
            'contacts' => (string) $event->contacts,
            'file' => $event->slug,
        ];

        return $data;
    }
}
