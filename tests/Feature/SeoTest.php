<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SeoTest extends TestCase
{
    /**
     * @return array<string, array{0: string, 1: string, 2: string}>
     */
    public static function indexablePages(): array
    {
        return [
            'home' => ['/', 'home', 'WebPage'],
            'about' => ['/about', 'about', 'ProfilePage'],
            'press' => ['/press', 'press', 'CollectionPage'],
            'gallery' => ['/gallery', 'gallery', 'ImageGallery'],
            'certificates' => ['/certificates', 'certificates', 'CollectionPage'],
            'contact' => ['/contact', 'contact', 'ContactPage'],
        ];
    }

    #[DataProvider('indexablePages')]
    public function test_pages_render_unique_meta_canonical_and_structured_data(string $path, string $route, string $pageType): void
    {
        config(['seo.indexing' => true]);

        $html = $this->get($path)->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, '<title>'));
        $this->assertSame(1, substr_count($html, '<h1'));
        $this->assertStringContainsString('<link rel="canonical" href="'.route($route).'">', $html);
        $this->assertStringContainsString('<meta name="robots" content="index, follow', $html);
        $this->assertStringContainsString('<meta property="og:image" content="http', $html);
        $this->assertStringContainsString('<meta name="twitter:card" content="summary_large_image">', $html);

        $graph = $this->jsonLdGraph($html);
        $types = array_column($graph, '@type');

        $this->assertContains('Person', $types);
        $this->assertContains('WebSite', $types);
        $this->assertContains($pageType, $types);

        $person = collect($graph)->firstWhere('@type', 'Person');
        $this->assertSame('Anand Dubey', $person['name']);
        $this->assertSame(route('home').'#person', $person['@id']);
    }

    public function test_titles_and_descriptions_are_unique_across_pages(): void
    {
        $pages = collect(self::indexablePages())->map(function (array $page): array {
            $html = $this->get($page[0])->getContent();
            preg_match('/<title>(.*?)<\/title>/', $html, $title);
            preg_match('/<meta name="description" content="(.*?)">/', $html, $description);

            return ['title' => $title[1], 'description' => $description[1]];
        });

        $this->assertCount(6, $pages->pluck('title')->unique());
        $this->assertCount(6, $pages->pluck('description')->unique());
    }

    public function test_certificates_page_exposes_an_item_list_of_credentials(): void
    {
        $graph = $this->jsonLdGraph($this->get('/certificates')->getContent());
        $list = collect($graph)->firstWhere('@type', 'ItemList');

        $this->assertSame(7, $list['numberOfItems']);
        $this->assertSame('EducationalOccupationalCredential', $list['itemListElement'][0]['item']['@type']);
    }

    public function test_home_structured_data_does_not_mention_the_current_employer(): void
    {
        $person = collect($this->jsonLdGraph($this->get('/')->getContent()))->firstWhere('@type', 'Person');

        $this->assertArrayNotHasKey('worksFor', $person);
    }

    public function test_pages_are_noindex_when_indexing_is_disabled(): void
    {
        config(['seo.indexing' => false]);

        $this->get('/about')->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }

    public function test_alternate_home_design_is_never_indexed(): void
    {
        config(['seo.indexing' => true]);

        $this->get('/home2')->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }

    public function test_robots_txt_allows_crawling_and_points_to_the_sitemap_when_indexing(): void
    {
        config(['seo.indexing' => true]);

        $this->get('/robots.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('Allow: /')
            ->assertSee('Sitemap: '.route('sitemap'));
    }

    public function test_robots_txt_blocks_everything_when_indexing_is_disabled(): void
    {
        config(['seo.indexing' => false]);

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Disallow: /')
            ->assertDontSee('Sitemap:');
    }

    public function test_sitemap_lists_public_pages_only(): void
    {
        $response = $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

        $xml = simplexml_load_string($response->getContent());
        $locations = [];

        foreach ($xml->url as $url) {
            $locations[] = (string) $url->loc;
        }

        $this->assertSame([route('home'), route('about'), route('press'), route('gallery'), route('certificates'), route('contact')], $locations);
        $this->assertStringNotContainsString('home2', $response->getContent());
    }

    public function test_llms_txt_summarises_the_site_for_ai_assistants(): void
    {
        $this->get('/llms.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('# Anand Dubey')
            ->assertSee('Country Head – India & South Asia', false)
            ->assertSee(route('certificates'))
            ->assertSee('Global Excellence Award for Visionary Business Leadership');
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function jsonLdGraph(string $html): array
    {
        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $matches);

        $data = json_decode($matches[1], true, flags: JSON_THROW_ON_ERROR);

        $this->assertSame('https://schema.org', $data['@context']);

        return $data['@graph'];
    }
}
