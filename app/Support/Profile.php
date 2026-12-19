<?php

namespace App\Support;

/**
 * Shared profile content used by both home page variants.
 *
 * Story content is taken from the CEO India Magazine cover story
 * (Vol 8, Issue 25), stored at public/media/ceo-india-magazine-anand-dubey.pdf.
 */
class Profile
{
    public const MAGAZINE_PDF = 'media/ceo-india-magazine-anand-dubey.pdf';

    public const LINKEDIN = 'https://www.linkedin.com/in/anand-dubey-829aa7148/';

    /**
     * Header links shared by the home page and the about page.
     *
     * @return array<string, string>
     */
    public static function navigation(): array
    {
        $home = route('home');

        return [
            'About' => route('about'),
            'Expertise' => $home.'#expertise',
            'Journey' => $home.'#journey',
            'Story' => $home.'#story',
            'Gallery' => $home.'#gallery',
            'Media' => $home.'#media',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function footerLinks(): array
    {
        $home = route('home');

        return [
            'Home' => $home,
            'About' => route('about'),
            'Expertise' => $home.'#expertise',
            'Journey' => $home.'#journey',
            'Story' => $home.'#story',
            'Career' => route('about').'#career',
            'Sectors' => $home.'#sectors',
            'Gallery' => $home.'#gallery',
            'Media' => $home.'#media',
            'Contact' => route('about').'#contact',
        ];
    }

    /**
     * "At a glance" facts about Anand Dubey.
     *
     * @return array<string, string>
     */
    public static function facts(): array
    {
        return [
            'Expertise' => 'Commercial, retail & industrial laundry',
            'Current role' => 'Country Head, India & South Asia',
            'Previously' => 'Country Manager, Alliance Laundry Systems (2014–2025)',
            'Experience' => '20+ years in commercial & industrial laundry',
            'Territory' => 'India · Nepal · Bhutan · South Asia',
            'Education' => 'MBA · JNV alumnus',
            'Hometown' => 'Purebadal, Bhadohi (Uttar Pradesh)',
            'Core focus' => 'Industrial & large on-premise laundry (OPL)',
        ];
    }

    /**
     * @return list<string>
     */
    public static function brands(): array
    {
        return ['Godrej & Boyce', 'KOHLER', 'Alliance Laundry Systems', 'Speed Queen', 'UClean', 'Washeteria'];
    }

    /**
     * @return array{intro: string, roots: list<array{when: string, title: string, body: string}>, values: list<array{word: string, meaning: string}>, quotes: list<string>, vision: string, advice: string}
     */
    public static function story(): array
    {
        return [
            'intro' => 'From a farming family in a small Uttar Pradesh village to becoming one of the most trusted voices in India’s laundry industry.',
            'roots' => [
                ['when' => 'Roots', 'title' => 'Purebadal, Bhadohi', 'body' => 'Grew up in a farming family in Purebadal, a small village in Uttar Pradesh’s Bhadohi district, where higher education was rare.'],
                ['when' => '1991', 'title' => 'Jawahar Navodaya Vidyalaya', 'body' => 'Became the first student from his region to qualify for JNV — schooling that taught resilience, discipline and adaptability.'],
                ['when' => 'MBA', 'title' => 'First MBA in his community', 'body' => 'Became the first MBA graduate from his community, then spent nearly a decade climbing the corporate ladder.'],
                ['when' => '2014', 'title' => 'Purpose over security', 'body' => 'Left a stable corporate path for India’s largely unorganised laundry industry — when it was still roadside ironing shops and premium dry cleaners.'],
            ],
            'values' => [
                ['word' => 'Sansaadhan', 'meaning' => 'Making the best use of whatever resources you have.'],
                ['word' => 'Sangharsh', 'meaning' => 'Understanding that struggle refines your character.'],
                ['word' => 'Sahanseelata', 'meaning' => 'Developing the resilience to endure difficult situations.'],
            ],
            'quotes' => [
                'Where others saw an ordinary service, I saw an industry waiting to be built.',
                'Network is Net Worth.',
                'Your background is not your limitation. It’s your foundation.',
            ],
            'vision' => 'The future belongs to centralized, automated, technology-driven laundry operations — with AI, robotics and data analytics playing an increasingly important role.',
            'advice' => 'True leadership is measured not by how far you go alone, but by how many people you help grow along the journey.',
        ];
    }

    /**
     * @return list<array{src: string, alt: string, caption: string, album: string}>
     */
    public static function gallery(): array
    {
        return [
            ['src' => 'images/gallery/speaking-laundry-automation.webp', 'alt' => 'Anand Dubey speaking on stage in front of a “Creating the future in laundry automation” slide', 'caption' => 'Creating the future in laundry automation', 'album' => 'events'],
            ['src' => 'images/gallery/iim-udaipur-01.webp', 'alt' => 'Anand Dubey speaking on a panel at IIM Udaipur', 'caption' => 'Panel discussion at IIM Udaipur', 'album' => 'iim'],
            ['src' => 'images/gallery/india-laundry-franchise-summit.webp', 'alt' => 'Anand Dubey on the red carpet at the India Laundry Franchise Summit', 'caption' => 'India Laundry Franchise Summit', 'album' => 'events'],
            ['src' => 'images/gallery/iim-udaipur-03.webp', 'alt' => 'Group photo of participants at IIM Udaipur', 'caption' => 'With participants at IIM Udaipur', 'album' => 'iim'],
            ['src' => 'images/gallery/iim-udaipur-06.webp', 'alt' => 'Anand Dubey receiving a memento at IIM Udaipur', 'caption' => 'Memento at IIM Udaipur', 'album' => 'iim'],
            ['src' => 'images/gallery/jensen-china-02.webp', 'alt' => 'Discussing a washer-extractor drum on a factory floor', 'caption' => 'On the factory floor', 'album' => 'factory'],
            ['src' => 'images/gallery/iim-udaipur-08.webp', 'alt' => 'Panel of speakers seated at IIM Udaipur', 'caption' => 'Industry panel, IIM Udaipur', 'album' => 'iim'],
            ['src' => 'images/gallery/jensen-china-07.webp', 'alt' => 'Group walking through a laundry equipment factory', 'caption' => 'Factory walkthrough', 'album' => 'factory'],
            ['src' => 'images/gallery/iim-udaipur-04.webp', 'alt' => 'Anand Dubey answering a question in a classroom at IIM Udaipur', 'caption' => 'Answering questions at IIM Udaipur', 'album' => 'iim'],
            ['src' => 'images/gallery/iim-udaipur-02.webp', 'alt' => 'Anand Dubey at the Indian Institute of Management Udaipur entrance', 'caption' => 'Indian Institute of Management Udaipur', 'album' => 'iim'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function galleryAlbums(): array
    {
        return ['all' => 'All', 'events' => 'Events', 'iim' => 'IIM Udaipur', 'factory' => 'Factory visits'];
    }

    /**
     * @return list<array{type: string, outlet: string, date: string, title: string, url: string, image: string|null}>
     */
    public static function media(): array
    {
        return [
            ['type' => 'Cover story', 'outlet' => 'CEO India Magazine', 'date' => 'Vol 8 · Issue 25', 'title' => 'The visionary behind India’s laundry revolution', 'url' => asset(self::MAGAZINE_PDF), 'image' => 'images/gallery/ceo-india-magazine-cover.webp'],
            ['type' => 'Interview', 'outlet' => 'Clean India Journal', 'date' => 'Nov 2025', 'title' => 'Taking charge of sustainable commercial laundry growth in India', 'url' => 'https://cleanindiajournal.com/jensen-taking-charge-of-the-sustainable-commercial-laundry-gr0wth-in-india/', 'image' => null],
            ['type' => 'Profile', 'outlet' => 'The Eastern Herald', 'date' => 'Jul 2026', 'title' => 'Anand Dubey: Global icon of the Indian laundry', 'url' => 'https://easternherald.com/2026/07/23/anand-dubey-global-icon-of-the-indian-laundry/', 'image' => null],
            ['type' => 'Profile', 'outlet' => 'Karostartup', 'date' => '2026', 'title' => 'Anand Dubey: Global icon of the Indian laundry', 'url' => 'https://www.karostartup.com/article/anand-dubey-global-icon-of-the-indian-laundry', 'image' => null],
            ['type' => 'Profile', 'outlet' => 'Today News Standard', 'date' => 'Jul 2026', 'title' => 'Anand Dubey: Global icon of the Indian laundry', 'url' => 'https://www.todaynewsstandard.co.in/2026/07/anand-dubey-global-icon-of-indian_084139137.html', 'image' => null],
        ];
    }

    /**
     * @return list<array{year: string, title: string, by: string, body: string, url: string, linkLabel: string, image: string, imageAlt: string, imagePosition: string}>
     */
    public static function awards(): array
    {
        return [
            ['year' => 'Cover story', 'title' => 'The Visionary Behind India’s Laundry Revolution', 'by' => 'CEO India Magazine · Vol 8, Issue 25', 'body' => 'Featured on the cover for leading India’s laundry revolution — from roots in rural Uttar Pradesh to building the future of commercial laundry.', 'url' => asset(self::MAGAZINE_PDF), 'linkLabel' => 'Read the cover story', 'image' => 'images/gallery/ceo-india-magazine-cover.webp', 'imageAlt' => 'CEO India Magazine cover featuring Anand Dubey', 'imagePosition' => 'object-top'],
            ['year' => 'Speaker', 'title' => 'Industry panel at IIM Udaipur', 'by' => 'Indian Institute of Management Udaipur', 'body' => 'Shared industry experience with participants on a panel at IIM Udaipur.', 'url' => self::LINKEDIN, 'linkLabel' => 'View on LinkedIn', 'image' => 'images/gallery/iim-udaipur-01.webp', 'imageAlt' => 'Anand Dubey speaking on a panel at IIM Udaipur', 'imagePosition' => 'object-center'],
            ['year' => '2026', 'title' => 'Global Icon of the Indian Laundry', 'by' => 'Press profile · Karostartup & The Eastern Herald', 'body' => 'Profiled for shaping India’s commercial and retail laundry ecosystem — from early self-service laundromats and franchise expansion to industrial laundry automation.', 'url' => 'https://www.karostartup.com/article/anand-dubey-global-icon-of-the-indian-laundry', 'linkLabel' => 'Read the feature', 'image' => 'images/gallery/speaking-laundry-automation.webp', 'imageAlt' => 'Anand Dubey speaking on laundry automation', 'imagePosition' => 'object-center'],
        ];
    }
}
