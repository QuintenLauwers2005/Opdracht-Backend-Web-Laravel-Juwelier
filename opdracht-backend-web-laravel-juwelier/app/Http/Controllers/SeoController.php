<?php

namespace App\Http\Controllers;

use App\Models\JewelryProduct;
use App\Models\NewsItem;
use Illuminate\Http\Response;

/**
 * Bestanden voor zoekmachines: sitemap.xml (alle publieke pagina's) en
 * robots.txt (wat niet geïndexeerd moet worden + waar de sitemap staat).
 */
class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $urls = collect([
            ['loc' => route('home'), 'priority' => '1.0'],
            ['loc' => route('jewelry.index'), 'priority' => '0.9'],
            ['loc' => route('news.index'), 'priority' => '0.7'],
            ['loc' => route('faq.index'), 'priority' => '0.5'],
            ['loc' => route('contact.create'), 'priority' => '0.6'],
            ['loc' => route('privacy'), 'priority' => '0.2'],
        ]);

        JewelryProduct::query()->select(['id', 'updated_at'])->orderBy('id')->each(
            fn ($product) => $urls->push([
                'loc' => route('jewelry.show', $product),
                'lastmod' => $product->updated_at?->toAtomString(),
                'priority' => '0.8',
            ])
        );

        NewsItem::query()->select(['id', 'updated_at'])->orderBy('id')->each(
            fn ($news) => $urls->push([
                'loc' => route('news.show', $news),
                'lastmod' => $news->updated_at?->toAtomString(),
                'priority' => '0.6',
            ])
        );

        return response()
            ->view('seo.sitemap', ['urls' => $urls], 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $lines = app()->isProduction()
            ? [
                'User-agent: *',
                'Disallow: /admin',
                'Disallow: /profiel',
                'Disallow: /login',
                'Disallow: /register',
                'Disallow: /forgot-password',
                '',
                'Sitemap: '.route('sitemap'),
            ]
            // Test- en ontwikkelomgevingen nooit in Google laten opduiken
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
