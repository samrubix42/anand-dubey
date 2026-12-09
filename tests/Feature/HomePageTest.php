<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Log;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_home_page_renders_profile_sections(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeLivewire('pages::home')
            ->assertSeeLivewire('career-timeline')
            ->assertSeeLivewire('contact-form')
            ->assertSee('JENSEN Group')
            ->assertSee('Washeteria')
            ->assertSee('UClean')
            ->assertSee('At a glance')
            ->assertSee('TumbleDry')
            ->assertSee('images/anand-dubey.webp')
            ->assertSee('images/impact-retail.webp')
            ->assertSee('images/jensen-industrial.webp')
            ->assertSee('contact-dialog-title')
            ->assertSee('Back to top')
            ->assertSee('Joins JENSEN Group')
            ->assertSee('Indian Railways')
            ->assertSee('id="awards"', false)
            ->assertSee('id="media"', false)
            ->assertSee('In the press')
            ->assertSee('linkedin.com/in/anand-dubey-829aa7148', false);
    }

    /**
     * @return array<string, array{0: string}>
     */
    public static function homePageVariants(): array
    {
        return ['home' => ['/'], 'home2' => ['/home2']];
    }

    #[DataProvider('homePageVariants')]
    public function test_home_pages_render_story_gallery_and_media_slider(string $path): void
    {
        $this->get($path)
            ->assertOk()
            ->assertSee('id="story"', false)
            ->assertSee('id="gallery"', false)
            ->assertSee('id="media"', false)
            ->assertSee('Purebadal')
            ->assertSee('Sansaadhan')
            ->assertSee('iim-udaipur-01.webp', false)
            ->assertSee('images/gallery/ceo-india-magazine-cover.webp', false)
            ->assertSee('media/ceo-india-magazine-anand-dubey.pdf', false);
    }

    public function test_about_page_renders_about_and_contact_sections(): void
    {
        $this->get('/about')
            ->assertOk()
            ->assertSeeLivewire('pages::about')
            ->assertSeeLivewire('contact-form')
            ->assertSee('About Anand Dubey')
            ->assertSee('id="about"', false)
            ->assertSee('id="contact"', false)
            ->assertSee('At a glance')
            ->assertSee('Purebadal, Bhadohi')
            ->assertSee('Get in touch');
    }

    public function test_career_timeline_switches_chapters(): void
    {
        Livewire::test('career-timeline')
            ->assertSet('selected', 'jensen')
            ->call('select', 'als')
            ->assertSet('selected', 'als')
            ->assertSee('Country Manager — India, Nepal & Bhutan');
    }

    public function test_career_timeline_ignores_unknown_chapters(): void
    {
        Livewire::test('career-timeline')
            ->call('select', 'does-not-exist')
            ->assertSet('selected', 'jensen');
    }

    public function test_contact_form_requires_valid_input(): void
    {
        Livewire::test('contact-form')
            ->set('email', 'not-an-email')
            ->call('send')
            ->assertHasErrors(['name' => 'required', 'email' => 'email', 'message' => 'required'])
            ->assertSet('sent', false);
    }

    public function test_contact_form_accepts_a_valid_enquiry(): void
    {
        Log::spy();

        Livewire::test('contact-form')
            ->set('name', 'Priya Shah')
            ->set('email', 'priya@example.com')
            ->set('topic', 'healthcare')
            ->set('message', 'We are planning a centralized hospital laundry.')
            ->call('send')
            ->assertHasNoErrors()
            ->assertSet('sent', true)
            ->assertSet('name', '');

        Log::shouldHaveReceived('info')->once();
    }

    public function test_home2_page_renders_editorial_layout_and_images(): void
    {
        $this->get('/home2')
            ->assertOk()
            ->assertSeeLivewire('pages::home2')
            ->assertSeeLivewire('contact-form')
            ->assertSee('font-warikoo-sans', false)
            ->assertSee('images/home2-hero-bg.webp')
            ->assertSee('images/anand-dubey.webp')
            ->assertSee('images/home2-facility.webp')
            ->assertSee('images/home2-speaking.webp')
            ->assertSee('images/impact-retail.webp')
            ->assertSee('images/jensen-industrial.webp')
            ->assertSee('Three chapters')
            ->assertSee('home2-contact-dialog-title');
    }

    public function test_home2_switches_career_chapters(): void
    {
        Livewire::test('pages::home2')
            ->assertSet('selectedChapter', 'jensen')
            ->call('selectChapter', 'als')
            ->assertSet('selectedChapter', 'als')
            ->assertSee('Country Manager — India, Nepal & Bhutan');
    }
}
