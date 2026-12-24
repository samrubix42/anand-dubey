<?php

namespace Tests\Feature;

use App\Support\Profile;
use Illuminate\Support\Facades\Log;
use Livewire\Livewire;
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
}
