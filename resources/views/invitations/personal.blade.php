@include('invitations._player', ['guest' => $guest, 'action' => route('invitations.respond', $guest)])
