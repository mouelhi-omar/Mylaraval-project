@extends('layouts.app')

@section('content')
    <div class="py-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-2">Blog & Actualités</h1>
        <p class="text-lg text-gray-600 mb-10">Retrouvez nos derniers articles, conseils et actualités web.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($articles as $article)
                <article class="bg-white rounded-xl shadow-md overflow-hidden transition-all duration-300 card-hover">
                    <!-- Fake image placeholder (you can add real ones later) -->
                    <div class="h-48 bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center text-white text-xl font-medium">
                        Article {{ $article['id'] }}
                    </div>

                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 mb-3">
                            <span>{{ $article['author'] }}</span>
                            <span class="mx-2">•</span>
                            <time>{{ \Carbon\Carbon::parse($article['date'])->format('d M Y') }}</time>
                        </div>

                        <h2 class="text-xl font-semibold text-gray-900 mb-3 line-clamp-2">
                            {{ $article['title'] }}
                        </h2>

                        <p class="text-gray-600 mb-4 line-clamp-3">
                            {{ $article['excerpt'] }}
                        </p>

                        <a href="{{ route('article', $article['id']) }}"
                           class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-medium">
                            Lire l'article
                            <svg class="ml-2 w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
@endsection
