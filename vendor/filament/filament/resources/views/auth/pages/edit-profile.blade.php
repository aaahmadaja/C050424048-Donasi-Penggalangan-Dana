@php
<x-filament-panels::page.simple>
    <x-slot name="heading">
        Sistem Donasi Penggalangan Dana
    </x-slot>

    <x-slot name="subheading">
        Silakan login untuk mengakses dashboard admin
    </x-slot>

    {{ $this->form }}

    <x-filament-panels::auth.login-actions />
</x-filament-panels::page.simple>

@endphp

<x-dynamic-component :component="$pageComponent">
    {{ $this->content }}
</x-dynamic-component>
