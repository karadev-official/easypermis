<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div>
    <div class="max-w-6xl mx-auto py-8 grid grid-cols-1 md:grid-cols-3 gap-8 ">
        <div class="flex flex-col gap-2 text-white text-shadow-xs text-shadow-black">
            <a href="">Contactez-nous</a>
            <a href="">Qui sommes-nous ?</a>
            <a href="">Livraison de votre permis de construire</a>
            <a href="">Condition générale de vente</a>
            <a href="">Mentions légales</a>
        </div>
        <div class="flex flex-col gap-2 text-white text-shadow-xs text-shadow-black">
            <div class="">
                <div class="grid grid-cols-1 md:grid-cols-4 items-center mb-3">
                    <div class="p-4 bg-primary shadow hover:cursor-pointer flex justify-center items-center rounded-full w-16 h-16">
                        <x-vaadin-youtube class="w-7 h-7" />
                    </div>
                    <div class="p-4 bg-primary shadow hover:cursor-pointer flex justify-center items-center rounded-full w-16 h-16">
                        <x-gmdi-facebook-o class="w-7 h-7" />
                    </div>
                    <div class="p-4 bg-primary shadow hover:cursor-pointer flex justify-center items-center rounded-full w-16 h-16">
                        <x-bi-instagram class="w-7 h-7" />
                    </div>
                    <div class="p-4 bg-primary shadow hover:cursor-pointer flex justify-center items-center rounded-full w-16 h-16">
                        <x-bi-linkedin class="w-7 h-7" />
                    </div>
                </div>
                <h3 class="text-2xl font-bold mb-4 mt-1">
                    EasyPermis
                </h3>
                <div>
                    <div class="w-16 h-1 bg-white mt-2 mb-4"></div>
                        <p>
                            <span>225 Rue Saint Nicolas – 50400 – GRANVILLE</span><br>
                            <span>SIREN 900 100 272 RCS Coutances</span>
                        </p>
                </div>
            </div>
        </div>
        <div class="flex flex-col  gap-2 text-white text-shadow-xs text-shadow-black">
            {{-- numero de téléphone  --}}
            <span class="hover:text-gray-300 text-4xl text-center">+33 01 23 45 67 89</span>
            {{-- Demander à être rappelé --}}
            <a href="#" class="hover:text-gray-300 p-4 w-full rounded-xl text-center shadow bg-secondary">Demander à être rappelé</a>
            {{-- Email --}}
            {{-- <a href="mailto:contact@example.com" class="hover:text-gray-300 p-4 w-full rounded-xl text-center shadow bg-secondary">Mail : contact@example.com</a> --}}
            <a href="#" class="hover:text-gray-300 p-4 w-full rounded-xl text-center shadow bg-secondary">Mail : contact@example.com</a>
        </div>
    </div>
</div>