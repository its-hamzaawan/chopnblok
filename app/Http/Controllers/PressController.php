<?php

namespace App\Http\Controllers;

use App\Models\PressArticle;
use Inertia\Inertia;
use Inertia\Response;

class PressController extends Controller
{
    public function index(): Response
    {
        $articles = PressArticle::query()
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->orderByDesc('published_at')
            ->get()
            ->map(function (PressArticle $article) {
                return [
                   'id' => $article->id,
    'title' => $article->title,
    'headline' => $article->headline ?: $article->title,
    'slug' => $article->slug,
    'source' => $article->source,
    'author' => $article->author,

    'date' => $article->published_at?->format('F j, Y'),
    'publishedAt' => $article->published_at?->format('Y-m-d'),

    'originalPublishedDate' => $article
        ->original_published_at
        ?->format('Y-m-d'),

    'originalPublishedDateFormatted' => $article
        ->original_published_at
        ?->format('M j, Y'),

    'image' => $article->image,
    'imageAlt' => $article->image_alt,

    'detailImage' => $article->detail_image,
    'detailImageAlt' => $article->detail_image_alt,
    'imageCaption' => $article->image_caption,

    'excerpt' => $article->excerpt,
    'content' => $article->content,
    'externalUrl' => $article->external_url,
                ];
            })
            ->values();

        return Inertia::render('Press', [
            'articles' => $articles,
        ]);
    }
}