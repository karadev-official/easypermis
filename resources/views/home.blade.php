@extends('layouts.guest')

{{-- title --}}
@section('title', 'EasyPermis - Accueil')

@section('content')
<div class="mt-32">
    {{-- Hero banner --}}
    <div class="bg-gray-200 h-96 w-full flex items-center justify-center">
        {{-- <img class="w-full h-full object-cover" src="https://placehold.co/1920x400" alt="" srcset=""> --}}
        <img class="w-full h-full" src="https://www.hydromax.tn/wp-content/uploads/2014/12/img_banner-thin_mountains.jpg" alt="" srcset="">
    </div>

    {{-- Main content --}}
    <div class="max-w-6xl mx-auto py-12 px-4">
        <h2 class="text-4xl font-bold mb-6 text-center">Permis de construire en ligne</h2>
        <p class="text-lg text-gray-700 mb-4">
            Un projet de maison individuelle, de cabane, de terrasse, de carport, de panneaux photovoltaïques ou encore de hangar agricole ? Vous l’avez sûrement constaté : le permis de construire ou la déclaration préalable de travaux est souvent l’étape la plus contraignante. Entre la paperasse administrative, les logiciels complexes, les plans de masse cotés en 3D, les calculs d’emprise au sol, les documents graphiques DP6, sans oublier les demandes de pièces complémentaires ou les refus de la mairie… cela peut vite devenir décourageant.
            Bonne nouvelle : EasyPermis s’occupe de tout pour vous.
        </p>
        <p class="text-lg text-gray-700 mb-4">
            Faites appel à notre bureau d’études et gagnez un temps précieux. Nous proposons des tarifs justes, tout en restant réactifs et flexibles selon vos contraintes. Notre objectif est simple : vous permettre d’obtenir votre autorisation en mairie et de concrétiser votre projet en toute sérénité. Le principe est (presque) magique : vous nous transmettez les informations nécessaires, et en quelques semaines, vous recevez un dossier complet, prêt à être déposé en mairie. Nous pouvons également gérer les échanges avec l’administration ainsi que les pièces complémentaires jusqu’à l’obtention de l’accord tacite.
        </p>
        <p class="text-lg text-gray-700 mt-8">
            Aujourd’hui, déposer une déclaration de travaux ou un permis de construire en ligne, c’est vraiment Easy… avec EasyPermis !
        </p>
    </div>

    {{-- stats --}}
    <div class="max-w-6xl mx-auto py-12 px-4">
        <h2 class="text-4xl font-bold mb-6 text-center">Nos statistiques</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            <div>
                <h3 class="text-3xl font-semibold text-blue-600">500+</h3>
                <p class="text-gray-700 mt-2">Projets réalisés</p>
            </div>
            <div>
                <h3 class="text-3xl font-semibold text-blue-600">98%</h3>
                <p class="text-gray-700 mt-2">Taux de satisfaction client</p>
            </div>
            <div>
                <h3 class="text-3xl font-semibold text-blue-600">10j</h3>
                <p class="text-gray-700 mt-2">Délai moyen de traitement</p>
            </div>
        </div>
        {{-- button Vers Offres --}}
        <div class="text-center mt-8">
            <a href="{{ route('tarifs') }}" class="px-6 py-3 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-300">
                Découvrez nos offres
            </a>
        </div>
    </div>

    {{-- Les étapes de votre permis de construire en ligne--}}
    <div class="bg-white">
        <div class="max-w-6xl mx-auto py-12 px-4">
            <h2 class="text-4xl font-bold mb-6 text-center">Les étapes de votre permis de construire en ligne</h2>
            <div class="space-y-8 flex flex-col">
                @foreach (
                [
                    'Commande', '1er contact', 'Élaboration du dossier', 'Version préliminaire',
                    'Paiement du solde', 'Version finale', 'Dépôt en mairie et délai d’instruction'
                ]
                as $index => $step)
                    <div class="flex items-start space-x-4">
                        <div class="">
                            <div class="h-10 w-10 rounded-full bg-secondary text-white flex items-center justify-center">
                                {{ $index + 1 }}
                            </div>
                        </div>
                        <div>
                            <h3 class="text-2xl font-semibold">{{ $step }}</h3>
                            <p class="text-gray-700 mt-2">
                                @switch($index)
                                    @case(0)
                                        Vous procédez à votre inscription sur notre site en ligne (1€).
                                        @break
                                    @case(1)
                                        Vous recevez un email vous permettant de remplir votre fiche projet en ligne, vous pourrez y joindre les documents dont vous disposez. Rassurez vous, nous travaillerons avec ce que vous avez.
                                        @break
                                    @case(2)
                                        Nous modélisons le projet sur notre logiciel de conception, et créons les différents plans et documents graphiques 3D. En fonction de votre prestation, nous étudions la faisabilité de votre projet, en amont. 
                                        @break
                                    @case(3)
                                        Une première version vous est envoyée par email, vous permettant de vérifier que nous avons bien compris votre projet, et que la qualité est à la hauteur de vos attentes.
                                        @break
                                    @case(4)
                                        Vous êtes invité à régler le solde de la prestation.
                                        @break
                                    @case(5)
                                        Votre permis de construire/déclaration préalable de travaux complet(e), avec le formulaire CERFA, vous est envoyé(e) par email.
                                        @break
                                    @case(6)
                                        Nous vous avons accompagné dans la réalisation de votre permis de construire/déclaration préalable de travaux en ligne, il ne vous reste plus qu’à le déposer en mairie. Mais le travail est loin d’être fini.
                                        Il y aura ensuite le délai d’instruction : d’importantes pièces complémentaires seront demandées systématiquement par la mairie (PCMI, attestations, cotes, notices…). En fonction du pack choisi, ce travail sera inclus dans notre intervention. 
                                        @break
                                @endswitch
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Envie de recevoir un exemple --}}
    {{-- faire une modal plus tard --}}
    <div class="">
        <div class="max-w-6xl mx-auto py-12 px-4 text-center ">
            <h2 class="text-4xl font-bold mb-6">Envie de recevoir un exemple de dossier complet ?</h2>
            <p class="text-lg text-left text-gray-700 mb-6">
                Laissez-nous votre email et nous vous enverrons un exemple de dossier complet de permis de construire ou déclaration préalable de travaux.
            </p>
            <button
                type="submit"
                class="px-6 py-2 cursor-pointer bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-300"
            >
                Recevoir l'exemple
            </button>
        </div>
    </div>

    {{-- Simulateur de déclaration de travaux ou de permis de construire --}}
    <div class="bg-white">
        <div class="max-w-6xl mx-auto py-12 px-4 text-center ">
            <h2 class="text-4xl font-bold mb-6">Simulateur de déclaration de travaux ou de permis de construire</h2>
            <p class="text-lg text-left text-gray-700 mb-6">
                Ce simulateur identifie automatiquement les démarches d’urbanisme à prévoir en fonction de la nature de votre projet et de la surface créée. En quelques secondes, il vous indique si vos travaux relèvent d’une déclaration préalable, d’un permis de construire ou ne nécessitent aucune formalité. Il vous suffit de sélectionner le type de projet et la surface concernée.
            </p>
            <button
                type="submit"
                class="px-6 py-2 cursor-pointer bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-300"
            >
                Accéder au simulateur
            </button>
        </div>
    </div>

    {{-- ils nous font confiance --}}
    <div class="">
        <div class="max-w-6xl mx-auto py-12 px-4">
            <h2 class="text-4xl font-bold text-left">Ils nous font confiance</h2>
            <h3 class="font-semibold mb-6">Exemple de réalisations</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-center">
                <div class="rounded-lg bg-white shadow-md overflow-hidden">
                    <img class="w-full h-48 object-cover mb-4 rounded-t-lg" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQV_Y6z_vxWvGqSnHkhBnUVA2zLr3fNXMhMnA&s" alt="Projet 1">
                    <div class="p-4">
                        <h4 class="text-xl font-semibold mb-2">Maison individuelle à Lyon</h4>
                        <p class="text-gray-700">Permis de construire pour une maison de 150m² avec garage.</p>
                    </div>
                </div>
                <div class="rounded-lg bg-white shadow-md overflow-hidden">
                    <img class="w-full h-48 object-cover mb-4 rounded-t-lg" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcThxXGE006Jsve9gs6FiAAzI5kq5ZBd98HYog&s" alt="Projet 2">
                    <div class="p-4">
                        <h4 class="text-xl font-semibold mb-2">Extension de maison à Marseille</h4>
                        <p class="text-gray-700">Déclaration préalable pour une extension de 30m².</p>
                    </div>
                </div>
                <div class="rounded-lg bg-white shadow-md overflow-hidden">
                    <img class="w-full h-48 object-cover mb-4 rounded-t-lg" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQWXG9IpsGN1TwanIzOCjyp4HDmj61Kp8TntQ&s" alt="Projet 3">
                    <div class="p-4">
                        <h4 class="text-xl font-semibold mb-2">Hangar agricole à Toulouse</h4>
                        <p class="text-gray-700">Permis de construire pour un hangar de 200m².</p>
                    </div>
                </div>
            </div>
            <div>
                {{-- button vers la page des réalisations --}}
                <div class="text-center mt-10">
                    <a target="_blank" href="{{ route('realisations') }}" class="px-6 py-3 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-300">
                        Voir toutes nos réalisations
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Avis google --}}
    <div class="bg-white py-12">
        <div class="max-w-6xl mx-auto px-4 text-center">
            <h2 class="text-4xl font-bold mb-6">Ce que disent nos clients</h2>
            <div class="space-y-8">
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <p class="text-gray-700 italic">"Excellent service ! Le dossier était complet et conforme aux attentes de la mairie. Je recommande vivement EasyPermis."</p>
                    <h4 class="mt-4 font-semibold">- Jean D.</h4>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <p class="text-gray-700 italic">"Rapide, efficace et professionnel. J'ai pu obtenir mon permis de construire sans stress grâce à leur équipe."</p>
                    <h4 class="mt-4 font-semibold">- Marie L.</h4>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <p class="text-gray-700 italic">"Le simulateur en ligne est très pratique pour savoir quelles démarches entreprendre. Le suivi client est également top !"</p>
                    <h4 class="mt-4 font-semibold">- Paul M.</h4>
                </div>
            </div>
        </div>
    </div>

    {{-- FAQ accordeon --}}
    <div>
        <div class="max-w-6xl mx-auto py-12 px-4">
            <h2 class="text-4xl font-bold mb-6 text-center">Foire aux questions</h2>
            <div class="space-y-4">
                @foreach ([
                    'La solution pour déposer votre permis de construire en ligne / déclaration préalable de travaux en ligne' => 'En général, les constructions neuves, les extensions de plus de 20m², et les changements de destination nécessitent un permis de construire.',
                    'Combien de temps faut-il pour obtenir un permis de construire ?' => 'Le délai moyen d’instruction est de 2 à 3 mois pour un permis de construire et d’environ 1 mois pour une déclaration préalable.',
                    'Quels documents dois-je fournir pour mon dossier ?' => 'Vous devrez fournir des plans, une notice descriptive, des photos du terrain, et le formulaire CERFA rempli.',
                    'Puis-je modifier mon projet après le dépôt du dossier ?' => 'Oui, mais cela peut entraîner des délais supplémentaires et des coûts additionnels.',
                ] as $question => $answer)
                    <div x-data="{ open: false }" class="border-b pb-4">
                        <button
                            @click="open = !open"
                            class="w-full text-left flex justify-between items-center py-2 focus:outline-none"
                        >
                            <span class="font-semibold text-lg">{{ $question }}</span>
                            <svg :class="{'transform rotate-180': open}" class="w-6 h-6 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="open" x-transition class="mt-2 text-gray-700">
                            {{ $answer }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Découvrez nos offres permis de construire et déclarations de travaux --}}
    <div class="bg-white">
        {{-- background url --}}
        <div class="max-w-6xl mx-auto py-12 px-4 text-center">
            <h2 class="text-4xl font-bold mb-6">Découvrez nos offres permis de construire et déclarations de travaux</h2>
            <p class="text-lg text-left text-gray-700 mb-6">
                Nous proposons plusieurs formules adaptées à vos besoins, que vous soyez un particulier ou un professionnel. Chaque offre inclut la création complète du dossier, l’assistance pour le dépôt en mairie, et le suivi jusqu’à l’obtention de l’autorisation.
            </p>
            <button
                type="submit"
                class="px-6 py-2 cursor-pointer bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-300"
            >
                Voir nos offres
            </button>
        </div>
    </div>
</div>
@endsection