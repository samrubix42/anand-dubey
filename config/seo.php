<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Search Engine Indexing
    |--------------------------------------------------------------------------
    |
    | When false, every page sends "noindex, nofollow" and robots.txt blocks
    | all crawlers. Indexing is on by default only in production so staging
    | and local copies never compete with the live site in search results.
    |
    */

    'indexing' => (bool) env('SEO_INDEXING', env('APP_ENV') === 'production'),

    'site_name' => 'Anand Dubey',

    'locale' => 'en_IN',

    'default_image' => 'images/og/anand-dubey.jpg',

    'default_image_alt' => 'Anand Dubey, arms crossed, inside an industrial laundry',

];
