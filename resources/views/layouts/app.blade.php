@php
    $titles = ['Profile settings' => 'Mon profil', 'Security settings' => 'Sécurité', 'Appearance settings' => 'Apparence'];
@endphp
<x-panel :title="$titles[$title ?? ''] ?? ($title ?? null)">
    {{ $slot }}
</x-panel>
