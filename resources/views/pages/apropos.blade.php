@extends('layouts.app')

@section('content')
    <div class="py-16 md:py-24 max-w-5xl mx-auto px-4">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6 text-center">
            À propos de MonSite
        </h1>
        <p class="text-xl text-gray-600 text-center mb-12 max-w-3xl mx-auto">
            Une petite structure passionnée par le développement web propre, rapide et durable.
        </p>

        <div class="prose prose-lg mx-auto text-gray-700">
            <p>
                Fondée en 2025 à Tunis, <strong>MonSite</strong> est née d’une conviction simple :
                les entreprises tunisiennes et internationales méritent des sites web et applications
                de qualité professionnelle sans payer des prix exorbitants.
            </p>

            <p>
                Spécialisée dans le framework <strong>Laravel</strong>, nous accompagnons startups,
                PME et indépendants dans la création de :
            </p>

            <ul class="list-disc pl-6 space-y-3 my-6">
                <li>Sites vitrines modernes et responsive</li>
                <li>Applications web sur mesure (gestion, e-commerce, intranet…)</li>
                <li>Blogs professionnels avec administration</li>
                <li>Intégrations API et systèmes externes</li>
                <li>Refonte et optimisation de projets existants</li>
            </ul>

            <h2 class="text-3xl font-bold mt-12 mb-6">Nos valeurs</h2>
            <div class="grid md:grid-cols-2 gap-8">
                <div>
                    <h3 class="text-xl font-semibold mb-3">Transparence</h3>
                    <p>Devis clair, planning visible, code source accessible.</p>
                </div>
                <div>
                    <h3 class="text-xl font-semibold mb-3">Qualité avant tout</h3>
                    <p>Code propre, tests automatisés, respect des bonnes pratiques Laravel.</p>
                </div>
                <div>
                    <h3 class="text-xl font-semibold mb-3">Proximité</h3>
                    <p>Communication directe, réactivité, accompagnement long terme.</p>
                </div>
                <div>
                    <h3 class="text-xl font-semibold mb-3">Durabilité</h3>
                    <p>Projets pensés pour durer et évoluer sans refonte complète.</p>
                </div>
            </div>

            <div class="mt-16 text-center">
                <p class="text-xl italic text-gray-600 mb-8">
                    « Un bon site web n’est pas seulement beau : il doit rapporter de l’argent, gagner du temps et faire gagner la confiance. »
                </p>
                <a href="{{ route('contact') }}"
                   class="inline-block px-10 py-5 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition shadow-md">
                    Parlons de votre projet →
                </a>
            </div>
        </div>
    </div>
@endsection
