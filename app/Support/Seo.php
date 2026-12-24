<?php

namespace App\Support;

/**
 * Search, social and structured-data metadata for one page.
 *
 * All titles, descriptions, images and Person data live in config/seo.php.
 * Page components call Seo::page('<route name>') and hand the result to their
 * layout through Livewire's layoutData(); the layout renders it with the
 * partials.seo.head view.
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

    /**
     * Build a page's meta from its config/seo.php entry (keyed by route name).
     *
     * @param  list<array<string, mixed>>  $schema  Extra JSON-LD nodes for this page.
     */
    public static function page(string $route, array $schema = []): self
    {
        $page = config("seo.pages.{$route}");

        throw_if($page === null, \InvalidArgumentException::class, "No SEO config for the [{$route}] page.");

        $breadcrumbs = isset($page['breadcrumb'])
            ? [['name' => 'Home', 'url' => route('home')], ['name' => $page['breadcrumb'], 'url' => route($route)]]
            : [];

        return new self(
            title: $page['title'],
            description: $page['description'],
            canonical: route($route),
            pageType: $page['page_type'] ?? 'WebPage',
            image: $page['image'] ?? null,
            imageAlt: $page['image_alt'] ?? null,
            type: $page['og_type'] ?? 'website',
            indexable: $page['indexable'] ?? true,
            withEmployer: $page['with_employer'] ?? true,
            breadcrumbs: $breadcrumbs,
            schema: $schema,
        );
    }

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
            'inLanguage' => config('seo.language'),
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
            'description' => config('seo.site_description'),
            'inLanguage' => config('seo.language'),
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
        $config = config('seo.person');

        $person = [
            '@type' => 'Person',
            '@id' => self::personId(),
            'name' => $config['name'],
            'url' => route('home'),
            'image' => [
                '@type' => 'ImageObject',
                'url' => asset($config['image']),
                'caption' => $config['name'],
            ],
            'description' => $withEmployer ? $config['description'] : $config['description_without_employer'],
            'disambiguatingDescription' => $config['disambiguating_description'],
            'nationality' => ['@type' => 'Country', 'name' => $config['nationality']],
            'birthPlace' => ['@type' => 'Place', 'name' => $config['birth_place']],
            'alumniOf' => collect($config['alumni_of'])->map(fn (array $school): array => array_filter([
                '@type' => $school['type'],
                'name' => $school['name'],
                'url' => $school['url'] ?? null,
            ]))->all(),
            'knowsAbout' => $config['knows_about'],
            'award' => collect(Profile::certificates())
                ->where('category', 'award')
                ->map(fn (array $certificate): string => $certificate['title'].' — '.$certificate['issuer'].' ('.substr($certificate['date'], 0, 4).')')
                ->values()
                ->all(),
            'sameAs' => $config['same_as'],
            'subjectOf' => collect(Profile::media())->map(fn (array $item): array => [
                '@type' => 'Article',
                'headline' => $item['title'],
                'url' => $item['url'],
                'image' => asset($item['image']),
                'publisher' => ['@type' => 'Organization', 'name' => $item['outlet']],
            ])->all(),
        ];

        if ($withEmployer) {
            $person['jobTitle'] = $config['job_title'];
            $person['worksFor'] = [
                '@type' => 'Organization',
                'name' => $config['employer']['name'],
                'url' => $config['employer']['url'],
            ];
        }

        return $person;
    }
}
