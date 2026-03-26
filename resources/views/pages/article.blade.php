@extends('layouts.app')

@section('content')
    <article class="py-12 max-w-4xl mx-auto">
        <header class="mb-10">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 leading-tight mb-4">
                {{ $article['title'] }}
            </h1>

            <div class="flex items-center text-gray-600 text-sm">
                <span>Par <span class="font-medium text-gray-900">{{ $article['author'] }}</span></span>
                <span class="mx-3">•</span>
                <time>{{ \Carbon\Carbon::parse($article['date'])->format('d F Y') }}</time>
            </div>
        </header>

        <div class="prose prose-lg max-w-none">
            <p class="lead text-xl text-gray-700 mb-8">{{ $article['excerpt'] }}</p>
            <p>{!! nl2br(e($article['content'])) !!}</p>
            <!-- You can split content into paragraphs better later -->
        </div>

        <div class="mt-12 pt-8 border-t border-gray-200">
            <a href="{{ route('blog') }}"
               class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium">
                ← Retour au blog
            </a>
        </div>
    </article>
@endsection
