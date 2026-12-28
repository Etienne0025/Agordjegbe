<x-panel title="Nouvel événement">
    <form method="POST" action="{{ route('events.store') }}" class="ev" enctype="multipart/form-data">
        @csrf
        @include('events._form')
        <button class="send">Créer l’événement</button>
    </form>
</x-panel>
