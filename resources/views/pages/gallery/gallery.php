<?php

use App\Support\Profile;
use App\Support\Seo;
use Illuminate\Contracts\View\View;
use Livewire\Component;

new class extends Component
{
    public function render(): View
    {
        $photos = Profile::fullGallery();

        return $this->view()->layoutData(['seo' => Seo::page('gallery', [[
            '@type' => 'ItemList',
            '@id' => route('gallery').'#photos',
            'name' => 'Photos of Anand Dubey',
            'numberOfItems' => count($photos),
            'itemListElement' => collect($photos)->values()->map(fn (array $photo, int $index): array => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'item' => [
                    '@type' => 'ImageObject',
                    'contentUrl' => asset($photo['src']),
                    'name' => $photo['caption'],
                    'description' => $photo['alt'],
                ],
            ])->all(),
        ]])]);
    }

    /**
     * @return array<string, mixed>
     */
    public function with(): array
    {
        $photos = Profile::fullGallery();

        return [
            'pageUrl' => route('gallery'),
            'homeUrl' => route('home'),
            'navigation' => Profile::navigation(),
            'footerLinks' => Profile::footerLinks(),
            'photos' => $photos,
            'albums' => Profile::fullGalleryAlbums(),
            'lightboxItems' => collect($photos)->map(fn (array $photo): array => [
                'src' => asset($photo['src']),
                'alt' => $photo['alt'],
                'caption' => $photo['caption'],
            ])->values()->all(),
        ];
    }
};
