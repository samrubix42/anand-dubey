<?php

namespace Tests\Feature;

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
}
