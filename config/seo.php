<?php

/*
|--------------------------------------------------------------------------
| SEO, AEO & GEO configuration
|--------------------------------------------------------------------------
|
| The single place for every page's meta data (title, description, share
| image, schema.org page type) and the Person entity that search engines
| and AI assistants use to identify Anand Dubey. Page components call
| App\Support\Seo::page('<route name>') to build their meta tags.
|
*/

return [

    /*
    | When false, every page sends "noindex, nofollow" and robots.txt blocks
    | all crawlers. On by default only in production so staging and local
    | copies never compete with the live site in search results.
    */
    'indexing' => (bool) env('SEO_INDEXING', env('APP_ENV') === 'production'),

    'site_name' => 'Anand Dubey',

    'site_description' => 'Official website of Anand Dubey, industry leader, laundry expert, speaker and mentor.',

    'locale' => 'en_IN',

    'language' => 'en-IN',

    'default_image' => 'images/og/anand-dubey.jpg',

    'default_image_alt' => 'Anand Dubey, arms crossed, inside an industrial laundry',

    /*
    | Per-page meta, keyed by route name.
    | Optional keys: image, image_alt, page_type (schema.org WebPage subtype),
    | og_type, indexable, with_employer (mention JENSEN in the Person entity).
    */
    'pages' => [

        'home' => [
            'title' => 'Anand Dubey | Laundry Industry Leader, Speaker and Mentor',
            'description' => 'Industry leader and laundry expert who has helped build India’s organised laundry sector since 2014. Explore his journey, expertise and press coverage.',
            'with_employer' => false,
        ],

        'about' => [
            'title' => 'About Anand Dubey | From Navodaya to the World',
            'description' => 'From a Navodaya school in rural Uttar Pradesh to Country Head, India and South Asia at JENSEN Group. Read the story behind his laundry industry career.',
            'breadcrumb' => 'About',
            'page_type' => 'ProfilePage',
            'og_type' => 'profile',
            'image' => 'images/pages/about-portrait.webp',
            'image_alt' => 'Anand Dubey in a traditional shawl, thoughtful portrait',
        ],

        'press' => [
            'title' => 'Anand Dubey in the Press | Covers, Interviews, Profiles',
            'description' => 'Cover stories in CEO India Magazine, Entrepreneur Street and Hindustan Insider, plus interviews on India’s laundry industry. Read every feature here.',
            'breadcrumb' => 'Press',
            'page_type' => 'CollectionPage',
            'image' => 'images/gallery/ceo-india-magazine-cover.webp',
            'image_alt' => 'CEO India Magazine cover featuring Anand Dubey',
        ],

        'gallery' => [
            'title' => 'Anand Dubey Photo Gallery | Events, Launches and IIM',
            'description' => 'Photos from IIM Sambalpur and IIM Udaipur, laundromat launches, laundry expos and factory visits across Anand Dubey’s career. Browse the full collection.',
            'breadcrumb' => 'Gallery',
            'page_type' => 'ImageGallery',
            'image' => 'images/pages/gallery-hero.webp',
            'image_alt' => 'Anand Dubey lighting the ceremonial lamp at an IIM Sambalpur event',
        ],

        'certificates' => [
            'title' => 'Certificates and Awards | Anand Dubey',
            'description' => 'See the 2026 Global Excellence Award for Visionary Business Leadership, the IIM Sambalpur Distinguished Speaker honour and a decade of industry recognitions.',
            'breadcrumb' => 'Certificates',
            'page_type' => 'CollectionPage',
            'image' => 'images/pages/certificates-hero.webp',
            'image_alt' => 'Anand Dubey receiving a Distinguished Speaker recognition on stage at IIM Sambalpur',
        ],

        'contact' => [
            'title' => 'Invite Anand Dubey to Speak | Contact and Media',
            'description' => 'Planning a conference, campus session or podcast? Invite Anand Dubey to talk about traditional industries, laundry and entrepreneurship. Send your enquiry.',
            'breadcrumb' => 'Contact',
            'page_type' => 'ContactPage',
            'image' => 'images/pages/contact-hero.webp',
            'image_alt' => 'Anand Dubey in conversation on stage at the Ideas Matter Most talk show, IIM Sambalpur',
        ],

    ],

    /*
    | The Person entity shared by every page's structured data.
    */
    'person' => [
        'name' => 'Anand Dubey',
        'image' => 'images/gallery/portrait-studio.webp',
        'description' => 'Anand Dubey is an Indian industry leader, laundry expert, speaker and mentor. He has worked in India’s laundry industry since 2014 and today serves as Country Head, India and South Asia at JENSEN Group.',
        'description_without_employer' => 'Anand Dubey is an Indian industry leader, laundry expert, speaker and mentor who has helped build India’s organised laundry industry since 2014.',
        'disambiguating_description' => 'Indian laundry industry leader, speaker and mentor from Bhadohi, Uttar Pradesh.',
        'job_title' => 'Country Head, India and South Asia',
        'employer' => ['name' => 'JENSEN Group', 'url' => 'https://www.jensen-group.com/'],
        'nationality' => 'India',
        'birth_place' => 'Purebadal, Bhadohi, Uttar Pradesh, India',
        'alumni_of' => [
            ['type' => 'EducationalOrganization', 'name' => 'Jawahar Navodaya Vidyalaya, Gyanpur, Bhadohi'],
            ['type' => 'CollegeOrUniversity', 'name' => 'Indian Institute of Management Udaipur', 'url' => 'https://www.iimu.ac.in/'],
        ],
        'knows_about' => [
            'Laundry industry',
            'Industrial laundry',
            'Commercial laundry',
            'Retail laundry and laundromats',
            'Laundry franchising',
            'Sustainable laundry',
            'Traditional industries',
            'Entrepreneurship',
            'Business leadership',
            'Sales and channel development',
        ],
        'same_as' => [
            'https://www.linkedin.com/in/anand-dubey-829aa7148/',
        ],
    ],

];
