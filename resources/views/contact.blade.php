@extends('layouts.guest')

@section('title', 'EasyPermis - Contact')

@section('content')
<div class="mt-32">
    <div class="max-w-6xl mx-auto py-12 px-4">
        <h1 class="text-4xl font-bold mb-6">Contactez-nous</h1>
        <p class="text-lg text-gray-700 mb-4">
            Vous avez des questions ou souhaitez en savoir plus sur nos services de permis de construire et de déclarations de travaux ? <br> N'hésitez pas à nous contacter via le formulaire ci-dessous ou par téléphone.
            Nos conseillers sont à votre disposition pour vous guider, vous accompagner dans vos démarches ou encore répondre à vos interrogations concernant le permis de construire en ligne. <br>
            <span>
                Du lundi au vendredi de 11h à 17h, par téléphone, par mail, par chat ou sur Facebook, ils tenteront de répondre au mieux à vos attentes.
            </span>
        </p>
        <form action="#" method="POST" class="space-y-6">
            @csrf
            <div class="flex gap-4">
                <div class="flex-1">
                    <label for="name" class="block text-sm font-medium text-gray-700">Nom</label>
                    <input type="text" name="name" id="name" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="flex-1">
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" id="email" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
            <div>
                <label for="message" class="block text-sm font-medium text-gray-700">   Message</label>
                <textarea name="message" id="message" rows="5" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
            </div>
            <div>
                <button type="submit" class="w-full px-6 py-3 cursor-pointer bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-300">
                    Envoyer
                </button>
            </div>
        </form>

        <div class="h-2 w-full border-b my-8"></div>

        <div class="flex gap-4">
            {{-- bouton de modal --}}
            <button class="px-6 py-3 bg-green-600 text-white rounded-md hover:bg-green-700 transition duration-300 mb-6">
                Demander à être appelé 
            </button>

            <a href="tel:+330123456789" class="px-6 py-3 bg-green-600 text-white rounded-md hover:bg-green-700 transition duration-300 mb-6">
                Nous appeler +33 01 23 45 67 89
            </a>
        </div>
    </div>
</div>
@endsection