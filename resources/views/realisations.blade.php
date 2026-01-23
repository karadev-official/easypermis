@extends('layouts.guest')

@section('title', 'EasyPermis - Réalisations')

@section('content')
<div class="mt-32">
    <div class="max-w-6xl mx-auto py-12 px-4">
        <h1 class="text-4xl font-bold mb-6">Nos réalisations</h1>
        <div>
            {{-- button pour donner son avis --}}
            <a href="#" class="px-6 py-3 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-300 mb-6 inline-block">
                Donnez votre avis
            </a>
        </div>
        <p class="text-lg text-gray-700 mb-4">
            Découvrez quelques-unes de nos réalisations récentes en matière de permis de construire et de déclarations de travaux. Nous sommes fiers de la diversité des projets que nous avons accompagnés, allant de petites rénovations à des constructions plus ambitieuses.
        </p>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-center">
            <livewire:realisation-card image="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcThxXGE006Jsve9gs6FiAAzI5kq5ZBd98HYog&s" title="Maison individuelle à Lyon" description="Permis de construire pour une maison de 150m² avec garage." />
            <livewire:realisation-card image="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcThxXGE006Jsve9gs6FiAAzI5kq5ZBd98HYog&s" title="Extension de maison à Marseille" description="Déclaration préalable pour une extension de 30m²." />
            <livewire:realisation-card image="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQWXG9IpsGN1TwanIzOCjyp4HDmj61Kp8TntQ&s" title="Hangar agricole à Toulouse" description="Permis de construire pour un hangar de 200m²." />
            <livewire:realisation-card image="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcThxXGE006Jsve9gs6FiAAzI5kq5ZBd98HYog&s" title="Maison individuelle à Lyon" description="Permis de construire pour une maison de 150m² avec garage." />
            <livewire:realisation-card description="Permis de construire pour une maison de 150m² avec garage." title="Maison individuelle à Lyon" image="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQV_Y6z_vxWvGqSnHkhBnUVA2zLr3fNXMhMnA&s" />
            <livewire:realisation-card description="Permis de construire pour un hangar de 200m²." title="Hangar agricole à Toulouse" image="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQWXG9IpsGN1TwanIzOCjyp4HDmj61Kp8TntQ&s" />
        </div>
    </div>
</div>
@endsection