<?php

use App\Support\Profile;
use App\Support\Seo;
use Illuminate\Contracts\View\View;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public const PER_PAGE = 12;

    #[Url(except: 'all')]
    public string $album = 'all';

    public function render(): View
    {
        $photos = Profile::fullGallery();

        $seo = Seo::page('gallery', [[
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
        ]]);

        if ($this->getPage() > 1) {
            $seo->canonical = route('gallery', ['page' => $this->getPage()]);
            $seo->title .= ' | Page '.$this->getPage();
        }

        return $this->view()->layoutData(['seo' => $seo]);
    }

    public function setAlbum(string $album): void
    {
        if (array_key_exists($album, Profile::fullGalleryAlbums())) {
            $this->album = $album;
            $this->resetPage();
        }
    }

    /**
     * Photos for the current album, 12 per page.
     */
    #[Computed]
    public function photos(): LengthAwarePaginator
    {
        $photos = collect(Profile::fullGallery())
            ->when($this->album !== 'all', fn ($photos) => $photos->where('album', $this->album))
            ->values();

        $page = min($this->getPage(), max(1, (int) ceil($photos->count() / self::PER_PAGE)));

        return new LengthAwarePaginator(
            $photos->forPage($page, self::PER_PAGE)->values(),
            $photos->count(),
            self::PER_PAGE,
            $page,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function with(): array
    {
        return [
            'pageUrl' => route('gallery'),
            'homeUrl' => route('home'),
            'navigation' => Profile::navigation(),
            'footerLinks' => Profile::footerLinks(),
            'albums' => Profile::fullGalleryAlbums(),
        ];
    }
};
