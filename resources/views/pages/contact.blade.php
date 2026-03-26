@extends('layouts.app')

@section('content')
    <div class="py-16 md:py-24 max-w-4xl mx-auto px-4">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 text-center mb-6">
            Contactez-nous
        </h1>
        <p class="text-xl text-gray-600 text-center mb-12">
            Une question ? Un projet ? Réponse sous 24h maximum.
        </p>

        <div class="grid md:grid-cols-2 gap-12">
            <!-- Infos contact -->
            <div>
                <h2 class="text-2xl font-semibold mb-6">Restons en contact</h2>

                <div class="space-y-6">
                    <div class="flex items-start">
                        <div class="text-indigo-600 text-2xl mr-4">📍</div>
                        <div>
                            <h3 class="font-medium">Adresse</h3>
                            <p class="text-gray-600">Tunis, Tunisie</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="text-indigo-600 text-2xl mr-4">✉️</div>
                        <div>
                            <h3 class="font-medium">Email</h3>
                            <p class="text-gray-600">contact@monsite.tn</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="text-indigo-600 text-2xl mr-4">📱</div>
                        <div>
                            <h3 class="font-medium">Téléphone</h3>
                            <p class="text-gray-600">+216 98 000 000</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="text-indigo-600 text-2xl mr-4">🕒</div>
                        <div>
                            <h3 class="font-medium">Horaires</h3>
                            <p class="text-gray-600">Lundi – Vendredi : 9h – 18h</p>
                        </div>
                    </div>
                </div>

                <div class="mt-12">
                    <h3 class="text-xl font-semibold mb-4">Pourquoi choisir MonSite ?</h3>
                    <ul class="space-y-3 text-gray-600">
                        <li>✓ Devis gratuit et sans engagement</li>
                        <li>✓ Réponse rapide (souvent le jour même)</li>
                        <li>✓ Projet 100% sur mesure</li>
                    </ul>
                </div>
            </div>

            <!-- Formulaire (version statique pour le moment – tu pourras le rendre fonctionnel plus tard) -->
            <div class="bg-white p-8 rounded-xl shadow-md">
                <h2 class="text-2xl font-semibold mb-8">Envoyez-nous un message</h2>

                <form class="space-y-6">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Nom complet</label>
                        <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Email professionnel</label>
                        <input type="email" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Téléphone (optionnel)</label>
                        <input type="tel" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Votre message / projet</label>
                        <textarea rows="6" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                    </div>

                    <button type="submit"
                            class="w-full py-4 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition shadow-md">
                        Envoyer mon message →
                    </button>
                </form>

                <p class="text-sm text-gray-500 mt-6 text-center">
                    Nous respectons votre vie privée – vos données ne seront jamais vendues.
                </p>
            </div>
        </div>
    </div>
@endsection
