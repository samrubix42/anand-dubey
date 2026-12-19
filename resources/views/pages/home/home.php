<?php

use App\Support\Profile;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Anand Dubey — Laundry Industry Expert')] class extends Component
{
    /**
     * @return array<string, mixed>
     */
    public function with(): array
    {
        $home = route('home');

        return [
            'pageUrl' => $home,
            'homeUrl' => $home,
            'navigation' => [
                'About Anand' => route('about'),
                'Expertise' => $home.'#expertise',
                'Press' => $home.'#press',
                'Gallery' => $home.'#gallery',
            ],
            'footerLinks' => [
                'Home' => $home,
                'About' => route('about'),
                'Expertise' => $home.'#expertise',
                'Press' => $home.'#press',
                'Gallery' => $home.'#gallery',
                'Contact' => route('about').'#contact',
            ],

            'quote' => Profile::story()['quotes'][0],
            'gallery' => Profile::gallery(),
            'albums' => Profile::galleryAlbums(),
            'press' => collect(Profile::media())->unique('outlet')->take(4)->values()->all(),
            'coverStory' => Profile::media()[0],
            'articles' => array_slice(Profile::media(), 1),

            'expertise' => [
                ['title' => 'Retail laundry', 'body' => 'Store formats and franchise models behind India’s organised laundry chains.'],
                ['title' => 'Industrial laundry', 'body' => 'Automated plants for hotels, hospitals and Indian Railways.'],
                ['title' => 'Sustainability', 'body' => 'Less water, energy and chemistry per kilo — without losing the finish.'],
            ],
        ];
    }
};
