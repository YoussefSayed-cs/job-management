@props(['title' => null])

<x-layouts::app :title="$title">
    <x-ui.toast />

    {{ $slot }}
</x-layouts::app>
