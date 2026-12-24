<?php

namespace App\Http\Controllers;

use App\Support\Profile;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    /**
     * Public pages listed in the sitemap, keyed by route name, with the view that renders each one.
     *
     * @var array<string, string>
     */
    private const PAGES = [
        'home' => 'pages/home/home.blade.php',
        'about' => 'pages/about/about.blade.php',
        'press' => 'pages/press/press.blade.php',
        'gallery' => 'pages/gallery/gallery.blade.php',
        'certificates' => 'pages/certificates/certificates.blade.php',
        'contact' => 'pages/contact/contact.blade.php',
    ];

    public function robots(): Response
    {
        $lines = config('seo.indexing')
            ? [
                'User-agent: *',
                'Allow: /',
                'Disallow: /home2',
                'Disallow: /livewire',
                '',
                'Sitemap: '.route('sitemap'),
            ]
            : [
                'User-agent: *',
                'Disallow: /',
            ];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap(): Response
    {
        $images = [
            'press' => collect(Profile::media())->map(fn (array $item): string => asset($item['image']))->all(),
            'gallery' => collect(Profile::fullGallery())->map(fn (array $photo): string => asset($photo['src']))->all(),
            'certificates' => collect(Profile::certificates())->map(fn (array $certificate): string => asset('images/certificates/'.$certificate['slug'].'-1600.webp'))->all(),
        ];

        $pages = collect(self::PAGES)->map(fn (string $view, string $route): array => [
            'url' => route($route),
            'lastmod' => date('Y-m-d', (int) filemtime(resource_path('views/'.$view))),
            'images' => $images[$route] ?? [],
        ])->values();

        return response()
            ->view('sitemap', ['pages' => $pages])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function llms(): Response
    {
        return response()
            ->view('llms', [
                'facts' => Profile::facts(),
                'certificates' => Profile::certificates(),
                'media' => Profile::media(),
                'topics' => Profile::speakingTopics(),
            ])
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
