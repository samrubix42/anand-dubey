<?php

use App\Support\Profile;
use App\Support\Seo;
use Illuminate\Contracts\View\View;
use Livewire\Component;

new class extends Component
{
    public function render(): View
    {
        return $this->view()->layoutData(['seo' => new Seo(
            title: 'Anand Dubey — Laundry Industry Leader, Speaker & Mentor | India',
            description: 'Anand Dubey is an industry leader, laundry expert, speaker and mentor. Since 2014 he has helped build India’s organised laundry industry — from early laundromats to 5,000+ retail stores.',
            canonical: route('home'),
            withEmployer: false,
        )]);
    }

    /**
     * @return array<string, mixed>
     */
    public function with(): array
    {
        $home = route('home');

        return [
            'pageUrl' => $home,
            'homeUrl' => $home,
            'navigation' => Profile::navigation(),
            'footerLinks' => Profile::footerLinks(),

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
