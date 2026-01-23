<?php

use Livewire\Component;

new class extends Component
{
    public function mount(){
        // 
    }
}
?>

<div class="max-w-6xl mx-auto py-8 rounded-lg flex flex-col md:flex-row md:items-center md:justify-between">
    <h1 class="text-3xl font-bold text-white text-shadow-xs text-shadow-black">
        <a href="{{ route('home') }}">
            EasyPermis
        </a>
    </h1>
    <nav class="text-white text-2xl mt-4 md:mt-0">
        <ul class="flex gap-12">
            <li class="cursor-pointer">
                <a href="{{ route('home') }}" class="hover:text-gray-300 text-shadow-xs text-shadow-black {{ request()->routeIs('home') ? 'font-bold text-gray-300' : '' }}">Accueil</a>
            </li>
            <li class="cursor-pointer">
                <a href="{{ route('tarifs') }}" class="hover:text-gray-300 text-shadow-xs text-shadow-black {{ request()->routeIs('tarifs') ? 'font-bold text-gray-300' : '' }}">Tarifs</a>
            </li>
            <li class="cursor-pointer">
                <a href="{{ route('realisations') }}" class="hover:text-gray-300 text-shadow-xs text-shadow-black {{ request()->routeIs('realisations') ? 'font-bold text-gray-300' : '' }}">Réalisations</a>
            </li>
            <li class="cursor-pointer">
                <a href="{{ route('contact') }}" class="hover:text-gray-300 text-shadow-xs text-shadow-black {{ request()->routeIs('contact') ? 'font-bold text-gray-300' : '' }}">Contact</a>
            </li>
        </ul>
    </nav>
</div>