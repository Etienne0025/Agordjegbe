<x-panel title="Modifier l’événement">
    <form method="POST" action="{{ route('events.update', $event) }}" class="ev" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('events._form')
        <button class="send">Enregistrer</button>
    </form>
</x-panel>
