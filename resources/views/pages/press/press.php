<?php

use App\Support\Profile;
use App\Support\Seo;
use Illuminate\Contracts\View\View;
use Livewire\Component;

new class extends Component
{
    public function render(): View
    {
        $media = Profile::media();

        return $this->view()->layoutData(['seo' => new Seo(
            title: 'Press & Media — Anand Dubey | Magazine Covers, Interviews and Profiles',
            description: 'Anand Dubey in the press: cover stories in CEO India Magazine, Entrepreneur Street and Hindustan Insider, plus interviews and profiles on India’s laundry industry.',
            canonical: route('press'),
            pageType: 'CollectionPage',
            image: $media[0]['image'],
            imageAlt: $media[0]['imageAlt'],
            breadcrumbs: [
                ['name' => 'Home', 'url' => route('home')],
                ['name' => 'Press', 'url' => route('press')],
            ],
            schema: [[
                '@type' => 'ItemList',
                '@id' => route('press').'#list',
                'name' => 'Press coverage of Anand Dubey',
                'numberOfItems' => count($media),
                'itemListElement' => collect($media)->values()->map(fn (array $item, int $index): array => [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'item' => [
                        '@type' => 'Article',
                        'headline' => $item['title'],
                        'url' => $item['url'],
                        'image' => asset($item['image']),
                        'genre' => $item['type'],
                        'publisher' => ['@type' => 'Organization', 'name' => $item['outlet']],
                        'about' => ['@id' => Seo::personId()],
                    ],
                ])->all(),
            ]],
        )]);
    }

    /**
     * @return array<string, mixed>
     */
    public function with(): array
    {
        $media = Profile::media();

        return [
            'pageUrl' => route('press'),
            'homeUrl' => route('home'),
            'navigation' => Profile::navigation(),
            'footerLinks' => Profile::footerLinks(),
            'outlets' => collect($media)->pluck('outlet')->unique()->values()->all(),
            'coverStory' => $media[0],
            'covers' => collect($media)->where('type', 'Cover story')->values()->all(),
            'stories' => collect($media)->where('type', '!=', 'Cover story')->values()->all(),
        ];
    }
};
