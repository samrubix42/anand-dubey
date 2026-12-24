<?php

namespace App\Support;

/**
 * Search, social and structured-data metadata for one page.
 *
 * Page components hand an instance to their layout through Livewire's
 * layoutData(); the layout renders it with the partials.seo.head view.
 * Every page shares the same Person and WebSite entities (linked by @id),
 * so search engines and AI assistants see one consistent identity.
 */
class Seo
{
    /**
     * @param  string  $pageType  Schema.org WebPage subtype (WebPage, ProfilePage, ContactPage, CollectionPage…).
     * @param  list<array{name: string, url: string}>  $breadcrumbs
     * @param  list<array<string, mixed>>  $schema  Extra JSON-LD nodes added to the page graph.
     */
    public function __construct(
        public string $title,
        public string $description,
        public string $canonical,
        public string $pageType = 'WebPage',
        public ?string $image = null,
        public ?string $imageAlt = null,
        public string $type = 'website',
        public bool $indexable = true,
        public bool $withEmployer = true,
        public array $breadcrumbs = [],
        public array $schema = [],
    ) {}

    public function robots(): string
    {
        if (! $this->indexable || ! config('seo.indexing')) {
            return 'noindex, nofollow';
        }

        return 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
    }

    public function imageUrl(): string
    {
        return asset($this->image ?? config('seo.default_image'));
    }

    public function imageAlt(): string
    {
        return $this->imageAlt ?? config('seo.default_image_alt');
    }

    public function siteName(): string
    {
        return config('seo.site_name');
    }

    public function jsonLd(): string
    {
        return json_encode(
            ['@context' => 'https://schema.org', '@graph' => $this->graph()],
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT,
        );
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function graph(): array
    {
        $page = [
            '@type' => $this->pageType,
            '@id' => $this->canonical.'#webpage',
            'url' => $this->canonical,
            'name' => $this->title,
            'description' => $this->description,
            'inLanguage' => 'en-IN',
            'isPartOf' => ['@id' => self::websiteId()],
            'about' => ['@id' => self::personId()],
            'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => $this->imageUrl()],
        ];

        if ($this->pageType === 'ProfilePage') {
            $page['mainEntity'] = ['@id' => self::personId()];
        }

        if ($this->breadcrumbs !== []) {
            $page['breadcrumb'] = ['@id' => $this->canonical.'#breadcrumb'];
        }

        $graph = [self::website(), self::person($this->withEmployer), $page];

        if ($this->breadcrumbs !== []) {
            $graph[] = [
                '@type' => 'BreadcrumbList',
                '@id' => $this->canonical.'#breadcrumb',
                'itemListElement' => collect($this->breadcrumbs)->values()->map(fn (array $crumb, int $index): array => [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'name' => $crumb['name'],
                    'item' => $crumb['url'],
                ])->all(),
            ];
        }

        return [...$graph, ...$this->schema];
    }

    public static function personId(): string
    {
        return route('home').'#person';
    }

    public static function websiteId(): string
    {
        return route('home').'#website';
    }

    /**
     * @return array<string, mixed>
     */
    public static function website(): array
    {
        return [
            '@type' => 'WebSite',
            '@id' => self::websiteId(),
            'url' => route('home'),
            'name' => config('seo.site_name'),
            'description' => 'Official website of Anand Dubey — industry leader, laundry expert, speaker and mentor.',
            'inLanguage' => 'en-IN',
            'publisher' => ['@id' => self::personId()],
        ];
    }

    /**
     * The canonical Person entity for Anand Dubey.
     *
     * @return array<string, mixed>
     */
    public static function person(bool $withEmployer = true): array
    {
        $person = [
            '@type' => 'Person',
            '@id' => self::personId(),
            'name' => 'Anand Dubey',
            'url' => route('home'),
            'image' => [
                '@type' => 'ImageObject',
                'url' => asset(Profile::PORTRAIT),
                'caption' => 'Anand Dubey',
            ],
            'description' => $withEmployer ? Profile::SUMMARY : 'Anand Dubey is an Indian industry leader, laundry expert, speaker and mentor who has helped build India’s organised laundry industry since 2014.',
            'disambiguatingDescription' => 'Indian laundry industry leader, speaker and mentor from Bhadohi, Uttar Pradesh.',
            'nationality' => ['@type' => 'Country', 'name' => 'India'],
            'birthPlace' => ['@type' => 'Place', 'name' => 'Purebadal, Bhadohi, Uttar Pradesh, India'],
            'alumniOf' => [
                ['@type' => 'EducationalOrganization', 'name' => 'Jawahar Navodaya Vidyalaya, Gyanpur, Bhadohi'],
                ['@type' => 'CollegeOrUniversity', 'name' => 'Indian Institute of Management Udaipur', 'url' => 'https://www.iimu.ac.in/'],
            ],
            'knowsAbout' => [
                'Laundry industry',
                'Industrial laundry',
                'Commercial laundry',
                'Retail laundry and laundromats',
                'Laundry franchising',
                'Sustainable laundry',
                'Traditional industries',
                'Entrepreneurship',
                'Business leadership',
                'Sales and channel development',
            ],
            'award' => collect(Profile::certificates())
                ->where('category', 'award')
                ->map(fn (array $certificate): string => $certificate['title'].' — '.$certificate['issuer'].' ('.substr($certificate['date'], 0, 4).')')
                ->values()
                ->all(),
            'sameAs' => [Profile::LINKEDIN],
            'subjectOf' => collect(Profile::media())->map(fn (array $item): array => [
                '@type' => 'Article',
                'headline' => $item['title'],
                'url' => $item['url'],
                'image' => asset($item['image']),
                'publisher' => ['@type' => 'Organization', 'name' => $item['outlet']],
            ])->all(),
        ];

        if ($withEmployer) {
            $person['jobTitle'] = 'Country Head – India & South Asia';
            $person['worksFor'] = [
                '@type' => 'Organization',
                'name' => 'JENSEN Group',
                'url' => 'https://www.jensen-group.com/',
            ];
        }

        return $person;
    }
}
