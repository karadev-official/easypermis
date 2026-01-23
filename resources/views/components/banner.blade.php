<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div class="max-w-6xl py-2 mx-auto flex flex-col md:flex-row md:items-center md:justify-between">
    {{-- Section tel --}}
    <div>
        <p class="text-white text-md flex items-center space-x-2">
            <a href="tel:+33123456789" class="hover:text-gray-300">+33 01 23 45 67 89</a>
        </p>
    </div>

    {{-- Section Mon Compte --}}
    <div class="mt-4 md:mt-0">
        <a href="{{ route('login') }}" class="text-white text-md hover:text-gray-300">
            Mon Compte
        </a>
    </div>
</div>