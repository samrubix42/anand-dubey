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
            title: 'Contact Anand Dubey — Speaking Invitations, Media & Collaborations',
            description: 'Invite Anand Dubey to speak, request a media interview or start an industry conversation. Keynotes, panels, guest lectures and podcasts on traditional industries, laundry and entrepreneurship.',
            canonical: route('contact'),
            pageType: 'ContactPage',
            breadcrumbs: [
                ['name' => 'Home', 'url' => route('home')],
                ['name' => 'Contact', 'url' => route('contact')],
            ],
            schema: [[
                '@type' => 'Service',
                '@id' => route('contact').'#speaking',
                'name' => 'Keynote speaking and mentoring by Anand Dubey',
                'serviceType' => 'Public speaking',
                'provider' => ['@id' => Seo::personId()],
                'areaServed' => ['@type' => 'Country', 'name' => 'India'],
                'availableChannel' => ['@type' => 'ServiceChannel', 'serviceUrl' => route('contact')],
                'hasOfferCatalog' => [
                    '@type' => 'OfferCatalog',
                    'name' => 'Signature keynotes',
                    'itemListElement' => collect(Profile::speakingTopics())->map(fn (array $topic): array => [
                        '@type' => 'Offer',
                        'itemOffered' => ['@type' => 'Service', 'name' => $topic['title'], 'description' => $topic['summary'], 'audience' => ['@type' => 'Audience', 'audienceType' => $topic['audience']]],
                    ])->all(),
                ],
            ]],
        )]);
    }

    /**
     * @return array<string, mixed>
     */
    public function with(): array
    {
        return [
            'pageUrl' => route('contact'),
            'homeUrl' => route('home'),
            'navigation' => Profile::navigation(),
            'footerLinks' => Profile::footerLinks(),
            'topics' => Profile::speakingTopics(),

        ];
    }
};
