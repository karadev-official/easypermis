@extends('layouts.guest')

@section('title', 'EasyPermis - Tarifs')

@section('content')
<div class="mt-32">
    <div class="max-w-6xl mx-auto py-12 px-4">
        <h1 class="text-4xl font-bold mb-6">Les packs permis de construire et déclarations de travaux</h1>
        <p class="text-lg text-gray-700 mb-4">
            Afin de répondre au mieux aux attentes des différents profils, nous avons constitué plusieurs packs permis de construire en ligne : du plus basic au plus complet. Chaque pack peut être complété par une ou plusieurs options, afin de répondre au mieux à vos besoins.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Pack Basic -->
            <div class="bg-white rounded-lg p-6 shadow-md flex flex-col justify-between">
                <div>
                    <h2 class="text-2xl font-bold mb-4">Pack Basic</h2>
                    <p class="text-lg font-semibold mb-4">199€</p>
                    <ul class="mb-6 space-y-2">
                        <li>- Étude de faisabilité</li>
                        <li>- Pré-instruction en mairie</li>
                    </ul>
                    <ul class="mb-6 space-y-2">
                        <li>- Avant projet sommaire</li>
                        <li>- Réalisation des plans</li>
                        <li>- Vue d’intégration 3D</li>
                        <li>- Remplissage du CERFA</li>
                        <li>- Assemblage du dossier</li>
                    </ul>

                    <ul class="mb-6 space-y-2">
                        <li>- Dépôt par voie dématérialisée</li>
                        <li>- Gestion du dossier en mairie</li>
                        <li>- Modification en cas de refus</li>
                    </ul>
                </div>
                <button class="w-full bg-blue-500 text-white py-2 rounded hover:bg-blue-600">Choisir le Pack Basic</button>
            </div>
            <!-- Pack Standard -->
            <div class="bg-white rounded-lg p-6 shadow-md flex flex-col justify-between">
                <div>
                    <h2 class="text-2xl font-bold mb-4">Pack Standard</h2>
                    <p class="text-lg font-semibold mb-4">299€</p>
                    <ul class="mb-6 space-y-2">
                        <li>- Étude de faisabilité</li>
                        <li>- Pré-instruction en mairie</li>
                    </ul>
                    <ul class="mb-6 space-y-2">
                        <li>- Avant projet sommaire</li>
                        <li>- Réalisation des plans</li>
                        <li>- Vue d’intégration 3D</li>
                        <li>- Remplissage du CERFA</li>
                        <li>- Assemblage du dossier</li>
                    </ul>

                    <ul class="mb-6 space-y-2">
                        <li>- Dépôt par voie dématérialisée</li>
                        <li>- Gestion du dossier en mairie</li>
                        <li>- Modification en cas de refus</li>
                    </ul>
                </div>
                <button class="w-full bg-blue-500 text-white py-2 rounded hover:bg-blue-600">Choisir le Pack Standard</button>
            </div>
            <!-- Pack Premium -->
            <div class="bg-white rounded-lg p-6 shadow-md flex flex-col justify-between">
                <div>
                    <h2 class="text-2xl font-bold mb-4">Pack Premium</h2>
                    <p class="text-lg font-semibold mb-2">Déclaration de travaux 499€</p>
                    {{-- <p class="text-lg font-semibold mb-4">Permis de construire 499€</p> --}}
                    <ul class="mb-6 space-y-2">
                        <li>- Étude de faisabilité</li>
                        <li>- Pré-instruction en mairie</li>
                    </ul>
                    <ul class="mb-6 space-y-2">
                        <li>- Avant projet sommaire</li>
                        <li>- Réalisation des plans</li>
                        <li>- Vue d’intégration 3D</li>
                        <li>- Remplissage du CERFA</li>
                        <li>- Assemblage du dossier</li>
                    </ul>

                    <ul class="mb-6 space-y-2">
                        <li>- Dépôt par voie dématérialisée</li>
                        <li>- Gestion du dossier en mairie</li>
                        <li>- Modification en cas de refus</li>
                    </ul>
                </div>
                <button class="w-full bg-blue-500 text-white py-2 rounded hover:bg-blue-600">Choisir le Pack Premium</button>
            </div>
        </div>

        <div>
            {{-- Les pièces à fournir --}}
            <h2 class="text-3xl font-bold mt-12 mb-3">Les pièces à fournir</h2>
            <p>
                Pour commencer votre dossier, seuls quelques informations simples suffisent : un petit croquis, quelques photos et une brève description de votre projet. Ces éléments nous permettent de comprendre rapidement votre demande et de préparer votre dossier en toute simplicité. Pas besoin d’être expert ni de fournir des documents techniques : on s’occupe du reste.
            </p>

            {{-- lien vers la page pièces à fournir --}}
            <div class="text-left mt-5">
                <a href="#" class="px-6 py-3 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-300">
                    Voir la liste complète des pièces à fournir
                </a>
            </div>
        </div>

        <div class="h-2 w-full border-b my-8"></div>

        <div>
            {{-- En combien de temps sera réalisé mon dossier ? --}}
            <h2 class="text-3xl font-bold mt-12 mb-3">En combien de temps sera réalisé mon dossier ?</h2>
            <div class="flex flex-row gap-3">
                <img class="w-90.5 h-60.25" src="https://media.gettyimages.com/id/1345384816/fr/photo/industrie-de-la-construction-et-ing%C3%A9nierie-dans-la-p%C3%A9riode-post-r%C3%A9cession.jpg?s=612x612&w=0&k=20&c=XpNYmuNSPeJmbRpNnFxVRwntWZavoJbIvhywgpeLk2c=" alt="" srcset="">
                <div class="flex flex-col gap-4 text-lg">
                    <p>
                        Une fois toutes les pièces reçues, notre équipe s’engage à réaliser votre dossier dans un <b>délai de 7 à 10 jours ouvrés</b>.
                        Nous comprenons l’importance de votre projet et mettons tout en œuvre pour vous fournir un service rapide et efficace, sans compromettre la qualité.
                    </p>
                    <p>
                        Le délai de réalisation dépend de la complexité de votre projet et du type de service que vous avez choisi. 
                        Comptez <b>2 à 3 jours de vérification pour la faisabilité</b>, puis environ 10 jours ouvrés pour la réalisation du dossier une fois que les pièces nécessaires auront été reçues. 
                        Toute demande de modification supplémentaire prolongera le délai de livraison du document. 
                        Une fois que vous serez satisfait du travail effectué, le dossier sera immédiatement déposé en ligne de manière dématérialisée.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection