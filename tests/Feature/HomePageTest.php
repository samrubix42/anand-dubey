<?php

namespace Tests\Feature;

use App\Support\Profile;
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
            ->assertSeeLivewire('contact-form')
            ->assertSee('laundry is')
            ->assertSee('an industry')
            ->assertSee('images/home-hero-1920.webp')
            ->assertSee('images/home-hero-1024.webp')
            ->assertSee('As featured on')
            ->assertSee('CEO India Magazine')
            ->assertSee('What I Do')
            ->assertSee('id="expertise"', false)
            ->assertSee('id="press"', false)
            ->assertSee('In The Press')
            ->assertSee('The visionary behind India’s laundry revolution')
            ->assertSee('Read the cover story')
            ->assertSee('Featured Stories')
            ->assertSee('id="gallery"', false)
            ->assertSee('id="contact"', false)
            ->assertSee('images/gallery/portrait-studio.webp')
            ->assertSee('contact-dialog-title')
            ->assertSee('Back to top');
    }

    public function test_home_page_shows_each_press_story_with_its_featured_image(): void
    {
        $response = $this->get('/')->assertOk()->assertSee('Featured Stories');

        foreach (array_slice(Profile::media(), 1) as $article) {
            $response->assertSee($article['image'], false)
                ->assertSee($article['outlet']);

            $this->assertFileExists(public_path($article['image']));
        }
    }

    public function test_home_page_focuses_on_laundry_expertise_without_highlighting_jensen(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('JENSEN')
            ->assertDontSee('Jensen')
            ->assertDontSee('jensen-group.com', false);
    }

    /**
     * @return array<string, array{0: string}>
     */
    public static function homePageVariants(): array
    {
        return ['home2' => ['/home2']];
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

    public function test_about_page_renders_story_and_questions(): void
    {
        $this->get('/about')
            ->assertOk()
            ->assertSeeLivewire('pages::about')
            ->assertSee('About Anand Dubey')
            ->assertSee('id="about"', false)
            ->assertSee('id="story"', false)
            ->assertSee('id="faq"', false)
            ->assertSee('From Navodaya to the world')
            ->assertSee('भ्रमण से भ्रम दूर होता है।')
            ->assertDontSee('Three chapters')
            ->assertSee('At a glance')
            ->assertSee('Purebadal, Bhadohi')
            ->assertSee('Who is Anand Dubey?')
            ->assertSee(route('contact'), false);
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
            ->set('topic', 'speaking')
            ->set('message', 'We would like to invite Anand to speak at our summit.')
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
            ->assertSee('Year by year')
            ->assertDontSee('Three chapters')
            ->assertSee('home2-contact-dialog-title');
    }
}
