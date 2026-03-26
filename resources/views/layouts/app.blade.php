<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Mon Site Professionnel' }} – Laravel Projet</title>

    <!-- Tailwind CSS CDN (v3.4+) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Optional: better fonts (Google Fonts) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }
        .card-hover:hover { transform: translateY(-6px); box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04); }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 antialiased">

    <!-- ── Navigation (improved, sticky + shadow) ── -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex-shrink-0">
                    <a href="{{ route('home') }}" class="text-xl font-bold text-indigo-600 hover:text-indigo-800 transition">
                        MonSite
                    </a>
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-indigo-600 font-medium transition">Accueil</a>
                    <a href="{{ route('apropos') }}" class="text-gray-700 hover:text-indigo-600 font-medium transition">À propos</a>
                    <a href="{{ route('services') }}" class="text-gray-700 hover:text-indigo-600 font-medium transition">Services</a>
                    <a href="{{ route('blog') }}" class="text-gray-700 hover:text-indigo-600 font-medium transition">Blog</a>
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-indigo-600 font-medium transition">Contact</a>
                </div>
                <!-- Mobile menu button (simple version) -->
                <div class="md:hidden">
                    <button class="text-gray-700 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main content with proper top padding -->
    <main class="pt-20 pb-16 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </main>

    <!-- ── Modern Professional Footer ── -->
    <footer class="bg-gray-900 text-gray-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Column 1: Brand -->
                <div>
                    <h3 class="text-lg font-semibold text-white mb-4">MonSite</h3>
                    <p class="text-sm">Votre partenaire fiable pour des solutions web modernes et performantes.</p>
                </div>

                <!-- Column 2: Navigation -->
                <div>
                    <h4 class="text-sm font-semibold text-gray-100 uppercase tracking-wider mb-4">Navigation</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Accueil</a></li>
                        <li><a href="{{ route('apropos') }}" class="hover:text-white transition">À propos</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-white transition">Services</a></li>
                        <li><a href="{{ route('blog') }}" class="hover:text-white transition">Blog</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition">Contact</a></li>
                    </ul>
                </div>

                <!-- Column 3: Contact -->
                <div>
                    <h4 class="text-sm font-semibold text-gray-100 uppercase tracking-wider mb-4">Contact</h4>
                    <ul class="space-y-2 text-sm">
                        <li>Email: contact@monsite.tn</li>
                        <li>Téléphone: +216 98 000 000</li>
                        <li>Adresse: Tunis, Tunisie</li>
                    </ul>
                </div>

                <!-- Column 4: Legal / Social -->
                <div>
                    <h4 class="text-sm font-semibold text-gray-100 uppercase tracking-wider mb-4">Légal</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-white transition">Mentions légales</a></li>
                        <li><a href="#" class="hover:text-white transition">Politique de confidentialité</a></li>
                        <li><a href="#" class="hover:text-white transition">CGU</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 pt-8 border-t border-gray-800 text-center text-sm">
                © {{ date('Y') }} MonSite. Tous droits réservés.
                <span class="text-gray-500">Développé avec Laravel & Tailwind CSS</span>
            </div>
        </div>
    </footer>

</body>
</html>
