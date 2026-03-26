@extends('layouts.app')

@section('content')
    <div class="py-16 md:py-24">
        <div class="text-center max-w-4xl mx-auto px-4 mb-16">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                Nos services de développement web
            </h1>
            <p class="text-xl text-gray-600">
                Du site vitrine à l’application métier complexe, nous construisons avec Laravel ce dont vous avez vraiment besoin.
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-7xl mx-auto px-4">
            <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-xl transition">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Site vitrine / Portfolio</h3>
                <p class="text-gray-600 mb-6">
                    Présentation élégante, rapide et optimisée SEO. Parfait pour indépendants, artisans, restaurants, professions libérales.
                </p>
                <ul class="list-disc pl-5 text-gray-600 space-y-2 text-sm">
                    <li>Design 100% responsive</li>
                    <li>Formulaire de contact</li>
                    <li>Intégration Google Maps / Analytics</li>
                    <li>Optimisation vitesse</li>
                </ul>
            </div>

            <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-xl transition">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Application web sur mesure</h3>
                <p class="text-gray-600 mb-6">
                    Gestion de stock, CRM light, réservation en ligne, espace client sécurisé…
                </p>
                <ul class="list-disc pl-5 text-gray-600 space-y-2 text-sm">
                    <li>Authentification & rôles</li>
                    <li>Tableaux de bord administrateur</li>
                    <li>Export PDF/Excel</li>
                    <li>Notifications email/SMS</li>
                </ul>
            </div>

            <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-xl transition">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">E-commerce Laravel</h3>
                <p class="text-gray-600 mb-6">
                    Boutique en ligne personnalisée sans les limites de WooCommerce ou Shopify.
                </p>
                <ul class="list-disc pl-5 text-gray-600 space-y-2 text-sm">
                    <li>Gestion catalogue avancée</li>
                    <li>Paiement en ligne (Floyd, PayPal…)</li>
                    <li>Promotions & codes promo</li>
                    <li>Espace client + suivi commande</li>
                </ul>
            </div>

            <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-xl transition">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Refonte & optimisation</h3>
                <p class="text-gray-600 mb-6">
                    Modernisez votre site existant, améliorez la vitesse, la sécurité et le SEO.
                </p>
                <ul class="list-disc pl-5 text-gray-600 space-y-2 text-sm">
                    <li>Audit complet</li>
                    <li>Migration vers Laravel</li>
                    <li>Responsive + mobile first</li>
                    <li>SEO technique</li>
                </ul>
            </div>

            <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-xl transition">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Maintenance & évolution</h3>
                <p class="text-gray-600 mb-6">
                    Contrat mensuel pour mises à jour, sauvegardes, monitoring et nouvelles fonctionnalités.
                </p>
                <ul class="list-disc pl-5 text-gray-600 space-y-2 text-sm">
                    <li>Sauvegardes automatiques</li>
                    <li>Monitoring uptime</li>
                    <li>Correctifs sécurité</li>
                    <li>Évolutions progressives</li>
                </ul>
            </div>

            <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-xl transition">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Formation & accompagnement</h3>
                <p class="text-gray-600 mb-6">
                    Apprenez à gérer votre back-office Laravel ou formez votre équipe.
                </p>
                <ul class="list-disc pl-5 text-gray-600 space-y-2 text-sm">
                    <li>Session 1-to-1</li>
                    <li>Documentation personnalisée</li>
                    <li>Vidéo tuto sur mesure</li>
                </ul>
            </div>
        </div>

        <div class="mt-20 text-center">
            <a href="{{ route('contact') }}"
               class="inline-block px-12 py-6 bg-indigo-600 text-white text-xl font-medium rounded-lg hover:bg-indigo-700 transition shadow-lg">
                Obtenir un devis personnalisé →
            </a>
        </div>
    </div>
@endsection
