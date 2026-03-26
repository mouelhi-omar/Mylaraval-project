<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    // Données dynamiques des 5 articles (16. ✓)
    private function getArticles()
    {
        return [
            [
                'id' => 1,
                'title' => 'Introduction à Laravel',
                'author' => 'Omar Ben Ali',
                'date' => '2026-03-01',
                'excerpt' => 'Découvrez pourquoi Laravel est le framework PHP le plus populaire en 2026.',
                'content' => 'Laravel est un framework PHP élégant et puissant qui suit le pattern MVC. Dans ce premier article nous allons voir l\'installation, la structure des dossiers et les premières routes.'
            ],
            [
                'id' => 2,
                'title' => 'Le système de routing avancé',
                'author' => 'Omar Ben Ali',
                'date' => '2026-03-05',
                'excerpt' => 'Routes nommées, paramètres, groupes et middleware expliqués simplement.',
                'content' => 'Les routes sont le cœur de toute application Laravel. Nous allons voir comment créer des routes dynamiques avec {id}, utiliser les routes nommées et les regrouper par préfixe.'
            ],
            [
                'id' => 3,
                'title' => 'Blade : le moteur de templates',
                'author' => 'Omar Ben Ali',
                'date' => '2026-03-08',
                'excerpt' => 'Layouts, sections, héritage et directives Blade.',
                'content' => 'Blade est le système de templating de Laravel. Nous allons créer un layout réutilisable avec navigation et footer comme demandé dans le projet.'
            ],
            [
                'id' => 4,
                'title' => 'Passage de données aux vues',
                'author' => 'Omar Ben Ali',
                'date' => '2026-03-10',
                'excerpt' => 'Compact, with, view::share et contrôleurs.',
                'content' => 'Dans ce projet nous passons un tableau de 5 articles depuis le contrôleur vers la vue blog et un article complet vers la page détail. C\'est exactement le point 16 du cahier des charges.'
            ],
            [
                'id' => 5,
                'title' => 'Design responsive avec Bootstrap',
                'author' => 'Omar Ben Ali',
                'date' => '2026-03-11',
                'excerpt' => 'CSS propre + Bootstrap 5 = site 100% responsive.',
                'content' => 'Nous utilisons Bootstrap 5 via CDN pour avoir un design moderne, mobile-friendly et professionnel sans écrire 500 lignes de CSS.'
            ]
        ];
    }

    public function home() { return view('pages.home', ['title' => 'Accueil']); }
    public function apropos() { return view('pages.apropos', ['title' => 'À propos']); }
    public function services() { return view('pages.services', ['title' => 'Services']); }
    public function contact() { return view('pages.contact', ['title' => 'Contact']); }

    public function blog()
    {
        $articles = $this->getArticles();
        return view('pages.blog', [
            'title' => 'Blog',
            'articles' => $articles
        ]);
    }

    public function article($id)
    {
        $articles = $this->getArticles();
        $article = collect($articles)->firstWhere('id', $id);

        if (!$article) {
            abort(404);
        }

        return view('pages.article', [
            'title' => $article['title'],
            'article' => $article
        ]);
    }
}
