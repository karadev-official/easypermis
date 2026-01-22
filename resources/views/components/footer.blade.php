<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div>
    {{-- trois colonnes --}}
    <div class="max-w-6xl mx-auto py-8 rounded-lg flex flex-col md:flex-row md:items-start md:justify-between gap-8">
        <div class="flex flex-col gap-2 mb-4 md:mb-0 text-white text-shadow-xs text-shadow-black">
            <a href="">Contactez-nous</a>
            <a href="">Qui sommes-nous ?</a>
            <a href="">Livraison de votre permis de construire</a>
            <a href="">Condition générale de vente</a>
            <a href="">Mentions légales</a>
        </div>
        <div class="flex flex-col gap-2 mb-4 md:mb-0 text-white text-shadow-xs text-shadow-black">
            <a href="#" class="hover:text-gray-300">Politique de confidentialité</a>
            <a href="#" class="hover:text-gray-300">Conditions d'utilisation</a>
        </div>
        <div class="flex flex-col gap-2 text-white text-shadow-xs text-shadow-black">
            <a href="#" class="hover:text-gray-300 ml-2">Facebook</a>
            <a href="#" class="hover:text-gray-300 ml-2">Twitter</a>
            <a href="#" class="hover:text-gray-300 ml-2">LinkedIn</a>
        </div>
    </div>
</div>