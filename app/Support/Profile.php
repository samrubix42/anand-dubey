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

    public const PORTRAIT = 'images/gallery/portrait-studio.webp';

    public const TAGLINE = 'Traditional Industries. Extraordinary Possibilities.';

    public const SUMMARY = 'Anand Dubey is an Indian industry leader, laundry expert, speaker and mentor. He has worked in India’s laundry industry since 2014 and today serves as Country Head – India & South Asia at JENSEN Group.';

    /**
     * Header links used by every page (the home header adds its own Contact link).
     *
     * @return array<string, string>
     */
    public static function navigation(): array
    {
        $home = route('home');

        return [
            'About Anand' => route('about'),
            'Expertise' => $home.'#expertise',
            'Press' => route('press'),
            'Gallery' => route('gallery'),
            'Certificates' => route('certificates'),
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
            'Press' => route('press'),
            'Gallery' => route('gallery'),
            'Certificates' => route('certificates'),
            'Contact' => route('contact'),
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
            'Current role' => 'Country Head – India & South Asia, JENSEN Group',
            'Previously' => 'Alliance Laundry Systems — first employee in India (2014–2025)',
            'Laundry industry' => 'Since 2014',
            'Countries explored' => '33',
            'Expertise' => 'Retail, commercial, industrial & sustainable laundry',
            'Education' => 'JNV Gyanpur · MBA · CXO Global Leadership, IIM Udaipur',
            'Hometown' => 'Purebadal, Bhadohi (Uttar Pradesh)',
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
     * Every photo for the gallery page: the home page selection plus further event and factory photos.
     *
     * @return list<array{src: string, alt: string, caption: string, album: string}>
     */
    public static function fullGallery(): array
    {
        return [
            ...self::gallery(),
            ['src' => 'images/gallery/iim-udaipur-09.webp', 'alt' => 'Participant asking a question during a session at IIM Udaipur', 'caption' => 'Q&A session, IIM Udaipur', 'album' => 'iim'],
            ['src' => 'images/gallery/iim-udaipur-05.webp', 'alt' => 'Classroom session in progress at IIM Udaipur', 'caption' => 'In the classroom, IIM Udaipur', 'album' => 'iim'],
            ['src' => 'images/gallery/iim-udaipur-07.webp', 'alt' => 'Lecture hall at IIM Udaipur during a leadership programme session', 'caption' => 'Leadership programme, IIM Udaipur', 'album' => 'iim'],
            ['src' => 'images/gallery/iim-udaipur-10.webp', 'alt' => 'Audience seated in the lecture hall at IIM Udaipur', 'caption' => 'Lecture hall, IIM Udaipur', 'album' => 'iim'],
            ['src' => 'images/gallery/jensen-factory-visit.webp', 'alt' => 'Anand Dubey outside a laundry equipment factory', 'caption' => 'Factory visit', 'album' => 'factory'],
            ['src' => 'images/gallery/jensen-china-09.webp', 'alt' => 'Anand Dubey with a colleague at a factory reception in China', 'caption' => 'Factory welcome, China', 'album' => 'factory'],
            ['src' => 'images/gallery/jensen-china-10.webp', 'alt' => 'Anand Dubey with the factory team at reception', 'caption' => 'With the factory team', 'album' => 'factory'],
            ['src' => 'images/gallery/jensen-china-04.webp', 'alt' => 'Anand Dubey in discussion with engineers on the factory floor', 'caption' => 'Discussion on the factory floor', 'album' => 'factory'],
            ['src' => 'images/gallery/jensen-china-05.webp', 'alt' => 'Production hall of a laundry equipment factory', 'caption' => 'Production hall tour', 'album' => 'factory'],
            ['src' => 'images/gallery/jensen-china-06.webp', 'alt' => 'Walking through the machining area of a laundry equipment factory', 'caption' => 'Machining area', 'album' => 'factory'],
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
     * Press coverage, newest cover story first. Images are each article's own featured image,
     * stored locally in public/images/press (the CEO India cover lives in the gallery folder).
     *
     * @return list<array{type: string, outlet: string, date: string, title: string, url: string, image: string, imageWidth: int, imageHeight: int, imageAlt: string}>
     */
    public static function media(): array
    {
        return [
            ['type' => 'Cover story', 'outlet' => 'CEO India Magazine', 'date' => 'Vol 8 · Issue 25', 'title' => 'The visionary behind India’s laundry revolution', 'url' => asset(self::MAGAZINE_PDF), 'image' => 'images/gallery/ceo-india-magazine-cover.webp', 'imageWidth' => 1200, 'imageHeight' => 1697, 'imageAlt' => 'CEO India Magazine cover featuring Anand Dubey'],
            ['type' => 'Interview', 'outlet' => 'Clean India Journal', 'date' => 'Nov 2025', 'title' => 'Taking charge of sustainable commercial laundry growth in India', 'url' => 'https://cleanindiajournal.com/jensen-taking-charge-of-the-sustainable-commercial-laundry-gr0wth-in-india/', 'image' => 'images/press/clean-india-journal.webp', 'imageWidth' => 640, 'imageHeight' => 800, 'imageAlt' => 'Anand Dubey at an industrial laundry exhibition stand, from the Clean India Journal interview'],
            ['type' => 'Profile', 'outlet' => 'The Eastern Herald', 'date' => 'Jul 2026', 'title' => 'Anand Dubey: Global icon of the Indian laundry', 'url' => 'https://easternherald.com/2026/07/23/anand-dubey-global-icon-of-the-indian-laundry/', 'image' => 'images/press/eastern-herald.webp', 'imageWidth' => 450, 'imageHeight' => 600, 'imageAlt' => 'Anand Dubey at a laundry equipment factory, featured image from The Eastern Herald profile'],
            ['type' => 'Profile', 'outlet' => 'Karostartup', 'date' => '2026', 'title' => 'Anand Dubey: Global icon of the Indian laundry', 'url' => 'https://www.karostartup.com/article/anand-dubey-global-icon-of-the-indian-laundry', 'image' => 'images/press/karostartup.webp', 'imageWidth' => 600, 'imageHeight' => 800, 'imageAlt' => 'Anand Dubey, featured image from the Karostartup profile'],
            ['type' => 'Cover story', 'outlet' => 'Entrepreneur Street', 'date' => 'Aug 2026', 'title' => 'The fabric of resilience: from a village dreamer to a global pioneer of India’s laundry revolution', 'url' => 'https://pubhtml5.com/lkbsj/goyc/', 'image' => 'images/press/entrepreneur-street.webp', 'imageWidth' => 566, 'imageHeight' => 800, 'imageAlt' => 'Entrepreneur Street magazine cover featuring Anand Dubey: The Fabric of Resilience'],
            ['type' => 'Cover story', 'outlet' => 'Hindustan Insider', 'date' => 'Issue 18', 'title' => 'Meet the top 12 influential personalities: Anand Kumar Dubey', 'url' => 'https://online.pubhtml5.com/lkbsj/hwox/', 'image' => 'images/press/hindustan-insider.webp', 'imageWidth' => 339, 'imageHeight' => 480, 'imageAlt' => 'Hindustan Insider magazine cover featuring Anand Kumar Dubey'],
            ['type' => 'Profile', 'outlet' => 'Today News Standard', 'date' => 'Jul 2026', 'title' => 'Anand Dubey: Global icon of the Indian laundry', 'url' => 'https://www.todaynewsstandard.co.in/2026/07/anand-dubey-global-icon-of-indian_084139137.html', 'image' => 'images/press/today-news-standard.webp', 'imageWidth' => 522, 'imageHeight' => 392, 'imageAlt' => 'Welcome slide for Anand Dubey, featured image from the Today News Standard profile'],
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

    /**
     * Awards, speaker recognitions and training certificates, newest first.
     *
     * Images live in public/images/certificates as {slug}-800.webp and {slug}-1600.webp.
     *
     * @return list<array{slug: string, category: string, title: string, recognition: string, issuer: string, event: string, date: string, dateLabel: string, location: string, description: string, width: int, height: int, alt: string}>
     */
    public static function certificates(): array
    {
        return [
            [
                'slug' => 'iim-sambalpur-distinguished-speaker-2026',
                'category' => 'speaking',
                'title' => 'Distinguished Speaker, Ideas Matter Most',
                'recognition' => 'Certificate of Recognition',
                'issuer' => 'Indian Institute of Management Sambalpur',
                'event' => 'Ideas Matter Most 2026',
                'date' => '2026-11-28',
                'dateLabel' => '28–29 November 2026',
                'location' => 'IIM Sambalpur, Odisha',
                'description' => 'Recognised as a Distinguished Speaker for sharing his views on “The Next Big Idea — Building What the World Needs Next”.',
                'width' => 1200,
                'height' => 1600,
                'alt' => 'IIM Sambalpur Certificate of Recognition presented to Anand Dubey as a Distinguished Speaker at Ideas Matter Most, November 2026',
            ],
            [
                'slug' => 'navodayan-business-meet-2026',
                'category' => 'speaking',
                'title' => 'Delegate, 11th Navodayan Business Meet',
                'recognition' => 'Delegate memento',
                'issuer' => 'Navodaya Council of Entrepreneurs',
                'event' => '11th Navodayan Business Meet — “Creating Connections, Building Bridges Together”',
                'date' => '2026-10-04',
                'dateLabel' => '4 October 2026',
                'location' => 'Novotel, Gomti Nagar, Lucknow',
                'description' => 'Took part as a delegate in the business meet that connects Jawahar Navodaya Vidyalaya alumni entrepreneurs and professionals.',
                'width' => 1200,
                'height' => 1600,
                'alt' => 'Framed memento from the 11th Navodayan Business Meet, organised by the Navodaya Council of Entrepreneurs in Lucknow, October 2026',
            ],
            [
                'slug' => 'global-excellence-award-2026',
                'category' => 'award',
                'title' => 'Global Excellence Award for Visionary Business Leadership',
                'recognition' => 'Award',
                'issuer' => 'Brands Accord',
                'event' => 'Global Excellence Awards 2026 (media partner: CEO India Magazine)',
                'date' => '2026',
                'dateLabel' => '2026',
                'location' => 'India',
                'description' => 'Awarded in the Visionary Business Leadership category for his role in building India’s organised laundry industry.',
                'width' => 1132,
                'height' => 1600,
                'alt' => 'Brands Accord Global Excellence Awards 2026 certificate awarding Anand Dubey in the Visionary Business Leadership category',
            ],
            [
                'slug' => 'nlp-elite-sales-strategy-2022',
                'category' => 'learning',
                'title' => 'NLP Certified Elite Sales & Strategy Program',
                'recognition' => 'Certificate of Achievement',
                'issuer' => 'NLP Limited',
                'event' => 'Elite Sales & Strategy Program, sponsored by Alliance Laundry Systems',
                'date' => '2022-07-19',
                'dateLabel' => '19–20 July 2022',
                'location' => 'India',
                'description' => 'Completed the two-day NLP Certified Elite Sales & Strategy Program.',
                'width' => 902,
                'height' => 636,
                'alt' => 'NLP Limited Certificate of Achievement for Anand Dubey, NLP Certified Elite Sales and Strategy Program, July 2022',
            ],
            [
                'slug' => 'texcare-laundrexnet-speaker-2018',
                'category' => 'speaking',
                'title' => 'Speaker, Conference on Laundry, Dry-Cleaning & Textile Care',
                'recognition' => 'Certificate of Appreciation',
                'issuer' => 'Texcare Forum India & LaundrexNet',
                'event' => 'Texcare Forum India · LaundrexNet 2018',
                'date' => '2018-01-20',
                'dateLabel' => '20 January 2018',
                'location' => 'Bombay Exhibition Centre, Mumbai',
                'description' => 'Spoke at India’s conference on laundry, dry-cleaning and textile care as Regional Sales Manager, Alliance Laundry Systems.',
                'width' => 1600,
                'height' => 1200,
                'alt' => 'Texcare Forum India and LaundrexNet Certificate of Appreciation to speaker Anand Dubey, Mumbai, January 2018',
            ],
            [
                'slug' => 'clean-india-laundrexnet-speaker-2017',
                'category' => 'speaking',
                'title' => 'Speaker at LaundrexNet, Clean India Technology Week',
                'recognition' => 'Certificate of Appreciation',
                'issuer' => 'Clean India Journal',
                'event' => 'Clean India Technology Week 2017 · LaundrexNet',
                'date' => '2017-01-18',
                'dateLabel' => '18–20 January 2017',
                'location' => 'HITEX Exhibition Centre, Hyderabad',
                'description' => 'Recognised as a speaker at LaundrexNet while Regional Manager, Alliance Laundry Systems.',
                'width' => 1200,
                'height' => 1600,
                'alt' => 'Clean India Journal Certificate of Appreciation to Anand Dubey, speaker at LaundrexNet, Hyderabad, January 2017',
            ],
            [
                'slug' => 'kohler-focus-adventure-2014',
                'category' => 'learning',
                'title' => 'Teambuilding, Leadership & Innovation Challenge',
                'recognition' => 'Certificate of Achievement',
                'issuer' => 'Focus Adventure for KOHLER',
                'event' => 'KOHLER “Accelerate 10 Billion” programme',
                'date' => '2014-07-11',
                'dateLabel' => '11 July 2014',
                'location' => 'India',
                'description' => 'Completed KOHLER’s Accelerate 10 Billion leadership, innovation and teambuilding challenge.',
                'width' => 1600,
                'height' => 1200,
                'alt' => 'Focus Adventure Certificate of Achievement awarded to Anand Dubey for the KOHLER Accelerate 10 Billion challenge, July 2014',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function certificateCategories(): array
    {
        return ['all' => 'All', 'award' => 'Awards', 'speaking' => 'Speaking', 'learning' => 'Learning'];
    }

    /**
     * Signature keynotes event organisers can choose from.
     *
     * @return list<array{title: string, summary: string, audience: string}>
     */
    public static function speakingTopics(): array
    {
        return [
            ['title' => 'The Next Big Idea May Be Hiding in Plain Sight', 'summary' => 'Discovering extraordinary opportunities in ordinary businesses.', 'audience' => 'Entrepreneurs · MBA students · Business conferences'],
            ['title' => 'Beyond Steam & Dreams', 'summary' => 'How laundry is turning from an everyday chore into a modern business ecosystem.', 'audience' => 'Industry associations · Investors · Hospitality'],
            ['title' => 'Beyond the Bell', 'summary' => 'Helping young minds discover careers and entrepreneurship beyond the conventional choices.', 'audience' => 'Schools · Navodaya students · Colleges'],
            ['title' => 'From Rural Roots to Global Boardrooms', 'summary' => 'A personal journey of education, ambition, resilience and leadership.', 'audience' => 'Educational institutions · Leadership events'],
            ['title' => 'Becoming a Student Again at 45', 'summary' => 'Why reinvention, curiosity and learning should never have an age limit.', 'audience' => 'Corporate professionals · Executive education'],
            ['title' => 'Traditional Businesses in a Digital World', 'summary' => 'Why the future belongs to those who apply technology to real-world problems.', 'audience' => 'Business schools · Entrepreneurship summits · MSMEs'],
        ];
    }
}
