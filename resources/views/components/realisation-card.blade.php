<?php

use Livewire\Component;

new class extends Component
{
    public $image = "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcThxXGE006Jsve9gs6FiAAzI5kq5ZBd98HYog&s";
    public $title = "Extension de maison à Marseille";
    public $description = "Déclaration préalable pour une extension de 30m².";
    public $link = "#";
    public $alt = "Projet 2";
    public $target = "_blank";
    public function mount(){
        // 
    }
};
?>

<a href="{{ $link }}" target="{{ $target }}" class="hover:scale-105 transition-transform duration-300">
    <div class="rounded-lg bg-white shadow-md overflow-hidden">
        <img class="w-full h-48 object-cover mb-4 rounded-t-lg" src="{{ $image }}" alt="{{ $alt }}">
        <div class="p-4">
            <h4 class="text-xl font-semibold mb-2">{{ $title }}</h4>
            <p class="text-gray-700">{{ $description }}</p>
        </div>
    </div>
</a>