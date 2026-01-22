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
                <a href="{{ route('home') }}" class="hover:text-gray-300 text-shadow-xs text-shadow-black">Accueil</a>
            </li>
            <li class="cursor-pointer">
                <a href="#" class="hover:text-gray-300 text-shadow-xs text-shadow-black">Tarifs</a>
            </li>
            <li class="cursor-pointer">
                <a href="#" class="hover:text-gray-300 text-shadow-xs text-shadow-black">Réalisations</a>
            </li>
            <li class="cursor-pointer">
                <a href="#" class="hover:text-gray-300 text-shadow-xs text-shadow-black">Contact</a>
            </li>
        </ul>
    </nav>
</div>