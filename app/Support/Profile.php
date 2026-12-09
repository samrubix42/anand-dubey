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
            'Story' => $home.'#story',
            'Career' => route('about').'#career',
            'JENSEN' => $home.'#jensen',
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
            'Story' => $home.'#story',
            'Career' => route('about').'#career',
            'Journey' => $home.'#journey',
            'Impact' => $home.'#impact',
            'JENSEN' => $home.'#jensen',
            'Awards' => $home.'#awards',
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
            'Current role' => 'Country Head, India & South Asia',
            'Company' => 'JENSEN Group (since June 2025)',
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
        return ['Godrej & Boyce', 'KOHLER', 'Alliance Laundry Systems', 'Speed Queen', 'UClean', 'JENSEN Group'];
    }

    /**
     * @return array{intro: string, roots: list<array{when: string, title: string, body: string}>, values: list<array{word: string, meaning: string}>, quotes: list<string>, vision: string, advice: string}
     */
    public static function story(): array
    {
        return [
            'intro' => 'From a farming family in a small Uttar Pradesh village to leading one of the world’s most respected laundry technology companies in South Asia.',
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
            ['src' => 'images/gallery/jensen-china-01.webp', 'alt' => 'Anand Dubey at the Welcome to JENSEN China sign', 'caption' => 'Visiting JENSEN China', 'album' => 'jensen'],
            ['src' => 'images/gallery/india-laundry-franchise-summit.webp', 'alt' => 'Anand Dubey on the red carpet at the India Laundry Franchise Summit', 'caption' => 'India Laundry Franchise Summit', 'album' => 'events'],
            ['src' => 'images/gallery/iim-udaipur-03.webp', 'alt' => 'Group photo of participants at IIM Udaipur', 'caption' => 'With participants at IIM Udaipur', 'album' => 'iim'],
            ['src' => 'images/gallery/jensen-china-03.webp', 'alt' => 'Discussing laundry equipment on the JENSEN China factory floor', 'caption' => 'On the JENSEN China production floor', 'album' => 'jensen'],
            ['src' => 'images/gallery/jensen-factory-visit.webp', 'alt' => 'Anand Dubey outside a JENSEN facility', 'caption' => 'At a JENSEN facility', 'album' => 'jensen'],
            ['src' => 'images/gallery/iim-udaipur-06.webp', 'alt' => 'Anand Dubey receiving a memento at IIM Udaipur', 'caption' => 'Memento at IIM Udaipur', 'album' => 'iim'],
            ['src' => 'images/gallery/jensen-china-02.webp', 'alt' => 'Walking past a tunnel washer at the JENSEN China factory', 'caption' => 'Tunnel washer production, JENSEN China', 'album' => 'jensen'],
            ['src' => 'images/gallery/iim-udaipur-08.webp', 'alt' => 'Panel of speakers seated at IIM Udaipur', 'caption' => 'Industry panel, IIM Udaipur', 'album' => 'iim'],
            ['src' => 'images/gallery/jensen-china-07.webp', 'alt' => 'Group walking through the JENSEN China factory', 'caption' => 'Factory walkthrough, JENSEN China', 'album' => 'jensen'],
            ['src' => 'images/gallery/iim-udaipur-02.webp', 'alt' => 'Anand Dubey at the Indian Institute of Management Udaipur entrance', 'caption' => 'Indian Institute of Management Udaipur', 'album' => 'iim'],
            ['src' => 'images/gallery/jensen-china-09.webp', 'alt' => 'Two visitors at the Welcome to JENSEN China wall', 'caption' => 'Welcome to JENSEN China', 'album' => 'jensen'],
            ['src' => 'images/gallery/jensen-china-10.webp', 'alt' => 'Group at the JENSEN China reception', 'caption' => 'With the JENSEN China team', 'album' => 'jensen'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function galleryAlbums(): array
    {
        return ['all' => 'All', 'events' => 'Events', 'iim' => 'IIM Udaipur', 'jensen' => 'JENSEN'];
    }

    /**
     * @return list<array{type: string, outlet: string, date: string, title: string, url: string, image: string|null}>
     */
    public static function media(): array
    {
        return [
            ['type' => 'Cover story', 'outlet' => 'CEO India Magazine', 'date' => 'Vol 8 · Issue 25', 'title' => 'The visionary behind India’s laundry revolution', 'url' => asset(self::MAGAZINE_PDF), 'image' => 'images/gallery/ceo-india-magazine-cover.webp'],
            ['type' => 'Interview', 'outlet' => 'Clean India Journal', 'date' => 'Nov 2025', 'title' => 'JENSEN: Taking charge of the sustainable commercial laundry growth in India', 'url' => 'https://cleanindiajournal.com/jensen-taking-charge-of-the-sustainable-commercial-laundry-gr0wth-in-india/', 'image' => null],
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
            ['year' => 'Cover story', 'title' => 'The Visionary Behind India’s Laundry Revolution', 'by' => 'CEO India Magazine · Vol 8, Issue 25', 'body' => 'Featured on the cover for leading India’s laundry revolution — from roots in rural Uttar Pradesh to building the future of commercial laundry at JENSEN.', 'url' => asset(self::MAGAZINE_PDF), 'linkLabel' => 'Read the cover story', 'image' => 'images/gallery/ceo-india-magazine-cover.webp', 'imageAlt' => 'CEO India Magazine cover featuring Anand Dubey', 'imagePosition' => 'object-top'],
            ['year' => 'Speaker', 'title' => 'Industry panel at IIM Udaipur', 'by' => 'Indian Institute of Management Udaipur', 'body' => 'Shared industry experience with participants on a panel at IIM Udaipur.', 'url' => self::LINKEDIN, 'linkLabel' => 'View on LinkedIn', 'image' => 'images/gallery/iim-udaipur-01.webp', 'imageAlt' => 'Anand Dubey speaking on a panel at IIM Udaipur', 'imagePosition' => 'object-center'],
            ['year' => '2026', 'title' => 'Global Icon of the Indian Laundry', 'by' => 'Press profile · Karostartup & The Eastern Herald', 'body' => 'Profiled for shaping India’s commercial and retail laundry ecosystem — from early self-service laundromats and franchise expansion to industrial automation at JENSEN.', 'url' => 'https://www.karostartup.com/article/anand-dubey-global-icon-of-the-indian-laundry', 'linkLabel' => 'Read the feature', 'image' => 'images/gallery/speaking-laundry-automation.webp', 'imageAlt' => 'Anand Dubey speaking on laundry automation', 'imagePosition' => 'object-center'],
        ];
    }
}
