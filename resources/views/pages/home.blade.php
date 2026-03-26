@extends('layouts.app')

@section('content')
    <div class="py-16 md:py-24">
        <!-- Hero section -->
        <div class="text-center max-w-4xl mx-auto px-4">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 leading-tight mb-6">
                Créez des sites web modernes, performants et sur mesure
            </h1>
            <p class="text-xl text-gray-600 mb-10">
                Agence spécialisée en développement Laravel – Nous transformons vos idées en applications web rapides, sécurisées et évolutives.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('services') }}"
                   class="inline-block px-8 py-4 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition shadow-md">
                    Découvrir nos services
                </a>
                <a href="{{ route('contact') }}"
                   class="inline-block px-8 py-4 border-2 border-indigo-600 text-indigo-600 font-medium rounded-lg hover:bg-indigo-50 transition">
                    Nous contacter
                </a>
            </div>
        </div>

        <!-- Features / Avantages -->
        <div class="mt-20 grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto px-4">
            <div class="bg-white p-8 rounded-xl shadow-md text-center">
                <div class="text-indigo-600 text-5xl mb-4">⚡</div>
                <h3 class="text-xl font-semibold mb-3">Rapidité & Performance</h3>
                <p class="text-gray-600">Applications optimisées avec Laravel, cache intelligent et code propre pour une vitesse maximale.</p>
            </div>
            <div class="bg-white p-8 rounded-xl shadow-md text-center">
                <div class="text-indigo-600 text-5xl mb-4">🔒</div>
                <h3 class="text-xl font-semibold mb-3">Sécurité renforcée</h3>
                <p class="text-gray-600">Protection contre les attaques courantes, authentification robuste et mises à jour régulières.</p>
            </div>
            <div class="bg-white p-8 rounded-xl shadow-md text-center">
                <div class="text-indigo-600 text-5xl mb-4">📈</div>
                <h3 class="text-xl font-semibold mb-3">Évolutivité</h3>
                <p class="text-gray-600">Architecture MVC moderne – votre projet grandit facilement avec votre entreprise.</p>
            </div>
        </div>

        <!-- Call to action bas de page -->
        <div class="mt-20 text-center">
            <h2 class="text-3xl font-bold text-gray-900 mb-6">Prêt à lancer votre projet ?</h2>
            <a href="{{ route('contact') }}"
               class="inline-block px-10 py-5 bg-indigo-600 text-white text-lg font-medium rounded-lg hover:bg-indigo-700 transition shadow-lg">
                Demander un devis gratuit →
            </a>
        </div>
    </div>
@endsection
