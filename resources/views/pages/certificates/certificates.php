<?php

use App\Support\Profile;
use App\Support\Seo;
use Illuminate\Contracts\View\View;
use Livewire\Component;

new class extends Component
{
    public function render(): View
    {
        $certificates = Profile::certificates();

        return $this->view()->layoutData(['seo' => new Seo(
            title: 'Certificates & Awards — Anand Dubey | Speaker Recognitions and Honours',
            description: 'Awards, speaker recognitions and certificates earned by Anand Dubey — including the 2026 Global Excellence Award for Visionary Business Leadership and Distinguished Speaker at IIM Sambalpur.',
            canonical: route('certificates'),
            pageType: 'CollectionPage',
            image: 'images/certificates/'.$certificates[0]['slug'].'-1600.webp',
            imageAlt: $certificates[0]['alt'],
            breadcrumbs: [
                ['name' => 'Home', 'url' => route('home')],
                ['name' => 'Certificates', 'url' => route('certificates')],
            ],
            schema: [[
                '@type' => 'ItemList',
                '@id' => route('certificates').'#list',
                'name' => 'Certificates and awards of Anand Dubey',
                'numberOfItems' => count($certificates),
                'itemListOrder' => 'https://schema.org/ItemListOrderDescending',
                'itemListElement' => collect($certificates)->values()->map(fn (array $certificate, int $index): array => [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'item' => [
                        '@type' => 'EducationalOccupationalCredential',
                        '@id' => route('certificates').'#'.$certificate['slug'],
                        'name' => $certificate['title'],
                        'description' => $certificate['description'],
                        'credentialCategory' => $certificate['recognition'],
                        'dateCreated' => $certificate['date'],
                        'image' => asset('images/certificates/'.$certificate['slug'].'-1600.webp'),
                        'recognizedBy' => ['@type' => 'Organization', 'name' => $certificate['issuer']],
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
        $certificates = Profile::certificates();

        return [
            'pageUrl' => route('certificates'),
            'homeUrl' => route('home'),
            'navigation' => Profile::navigation(),
            'footerLinks' => Profile::footerLinks(),
            'certificates' => $certificates,
            'categories' => Profile::certificateCategories(),
            'lightboxItems' => collect($certificates)->map(fn (array $certificate): array => [
                'src' => asset('images/certificates/'.$certificate['slug'].'-1600.webp'),
                'alt' => $certificate['alt'],
                'title' => $certificate['title'],
                'meta' => $certificate['issuer'].' · '.$certificate['dateLabel'],
            ])->values()->all(),
        ];
    }
};
