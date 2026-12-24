<?php

namespace Tests\Feature;

use App\Support\Profile;
use Livewire\Livewire;
use Tests\TestCase;

class SitePagesTest extends TestCase
{
    public function test_certificates_page_lists_every_certificate_with_its_image(): void
    {
        $response = $this->get('/certificates')
            ->assertOk()
            ->assertSeeLivewire('pages::certificates')
            ->assertSee('All Recognitions')
            ->assertSee('Distinguished Speaker, Ideas Matter Most')
            ->assertSee('Global Excellence Award for Visionary Business Leadership');

        foreach (Profile::certificates() as $certificate) {
            $response->assertSee('id="'.$certificate['slug'].'"', false)
                ->assertSee('images/certificates/'.$certificate['slug'].'-800.webp', false);

            $this->assertFileExists(public_path('images/certificates/'.$certificate['slug'].'-800.webp'));
            $this->assertFileExists(public_path('images/certificates/'.$certificate['slug'].'-1600.webp'));
        }
    }

    public function test_press_page_lists_every_story_with_its_featured_image(): void
    {
        $response = $this->get('/press')
            ->assertOk()
            ->assertSeeLivewire('pages::press')
            ->assertSee('Cover Story')
            ->assertSee('All Coverage')
            ->assertSee('Media Enquiries');

        foreach (Profile::media() as $item) {
            $response->assertSee($item['image'], false)
                ->assertSee($item['url'], false);
        }
    }

    public function test_gallery_page_shows_the_first_twelve_photos_with_pagination(): void
    {
        $photos = Profile::fullGallery();

        $response = $this->get('/gallery')
            ->assertOk()
            ->assertSeeLivewire('pages::gallery')
            ->assertSee('Photo Gallery')
            ->assertSee('aria-label="Gallery pages"', false)
            ->assertDontSee('wire:key="photo-'.$photos[12]['src'].'"', false);

        foreach (array_slice($photos, 0, 12) as $photo) {
            $response->assertSee('wire:key="photo-'.$photo['src'].'"', false);
        }

        foreach ($photos as $photo) {
            $this->assertFileExists(public_path($photo['src']));
        }
    }

    public function test_gallery_pages_and_album_filter(): void
    {
        $photos = Profile::fullGallery();

        Livewire::test('pages::gallery')
            ->call('gotoPage', 2)
            ->assertSee($photos[12]['src'], false)
            ->assertDontSee($photos[0]['src'], false)
            ->call('setAlbum', 'industry')
            ->assertSet('album', 'industry')
            ->assertSet('paginators.page', 1)
            ->assertSee('images/gallery/softwash-launch.webp', false)
            ->assertDontSee('images/gallery/iim-udaipur-01.webp', false)
            ->call('setAlbum', 'not-an-album')
            ->assertSet('album', 'industry');
    }

    public function test_gallery_page_two_has_its_own_canonical_url(): void
    {
        $this->get('/gallery?page=2')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.route('gallery', ['page' => 2]).'">', false)
            ->assertSee('| Page 2</title>', false);
    }

    public function test_contact_page_renders_form_and_speaking_topics(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertSeeLivewire('pages::contact')
            ->assertSeeLivewire('contact-form')
            ->assertSee('begin with a hello')
            ->assertSee('id="contact-form"', false)
            ->assertSee('Signature keynotes')
            ->assertSee('The Next Big Idea May Be Hiding in Plain Sight')
            ->assertSee('Speaking invitation');
    }

    public function test_contact_form_rejects_unknown_topics(): void
    {
        Livewire::test('contact-form')
            ->set('name', 'Priya Shah')
            ->set('email', 'priya@example.com')
            ->set('topic', 'hospitality')
            ->set('message', 'We would like to invite Anand to speak.')
            ->call('send')
            ->assertHasErrors(['topic' => 'in'])
            ->assertSet('sent', false);
    }

    public function test_inner_pages_link_to_each_other(): void
    {
        foreach (['/about', '/press', '/gallery', '/certificates', '/contact'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('href="'.route('about').'"', false)
                ->assertSee('href="'.route('press').'"', false)
                ->assertSee('href="'.route('gallery').'"', false)
                ->assertSee('href="'.route('certificates').'"', false)
                ->assertSee('href="'.route('contact').'"', false);
        }
    }

    public function test_home_page_links_to_new_pages(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('href="'.route('press').'"', false)
            ->assertSee('href="'.route('certificates').'"', false)
            ->assertSee('href="'.route('contact').'"', false);
    }
}
