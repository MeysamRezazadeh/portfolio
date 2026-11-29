<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Owner Details
    |--------------------------------------------------------------------------
    | These are the fallback values used when Settings have not yet been seeded
    | or when the database is unavailable (e.g. during build). All of these can
    | be overridden at runtime via the Settings admin panel.
    */

    'owner' => [
        'name'       => 'Meysam Rezazadeh',
        'title'      => 'Full-Stack Software Engineer',
        'email'      => env('MAIL_TO_ADDRESS', 'mey.rezazadeh@gmail.com'),
        'telegram'   => '@meysamrezazadeh',
        'github'     => 'https://github.com/MeysamRezazadeh',
        'linkedin'   => 'https://linkedin.com/in/meysamrezazadeh',
        'location'   => 'Yerevan, Armenia',
        'tagline'    => 'I build the whole thing. The idea, the app, the server it runs on, and the alert that fires before it breaks.',
    ],

    /*
    | The CV PDF. Drop the file here (storage survives deploys) and the
    | Download CV buttons switch on by themselves; until then they say "coming soon".
    */
    'cv_path' => env('CV_PATH', resource_path('cv/Meysam-Rezazadeh-CV.pdf')),
    'cv_name' => 'Meysam-Rezazadeh-CV.pdf',

    /*
    | Experience, quotes and the timeline. Facts confirmed by Meysam and by the
    | two recommendation letters (Feb 2026). No numbers, no old portfolio data.
    */
    'experience' => [
        ['org' => 'Eshterakyar', 'role' => 'Founder', 'when' => 'May 2025 - now', 'kind' => 'Own product', 'line' => 'My SaaS for sending to every messenger at once. 1,900+ users and 125+ paying customers in six months, with no advertising.'],
        ['org' => 'SedayeZarand News Agency', 'role' => 'Android app, website and automation', 'when' => 'Sep 2017 - now', 'kind' => 'Ongoing contract', 'line' => 'Built their Android app, run the site\'s technical side, on call when anything breaks.'],
        ['org' => 'Freelance', 'role' => 'Apps and websites', 'when' => 'Mar 2022 - now', 'kind' => 'Freelance', 'line' => 'A news site and newsroom app, and a university\'s student app.'],
        ['org' => "Hosh Afzar Tose'e Elm", 'role' => 'Full-Stack Software Engineer', 'when' => 'Aug 2023 - Sep 2026', 'kind' => 'Job', 'line' => 'Three years on Giyahban and client projects, from the apps to the servers. Still on call when something breaks.'],
        ['org' => 'Hiam', 'role' => 'Laravel Developer', 'when' => 'Oct 2023 - Dec 2023', 'kind' => 'Contract', 'line' => 'REST APIs in an existing Laravel codebase, documented with OpenAPI, with code review on every change.'],
    ],

    'education' => [
        ['school' => 'Technical and Vocational University', 'degree' => 'B.Sc. in Computer Engineering', 'when' => 'Sep 2021 - Feb 2026', 'line' => 'My graduation project was the live class board, still in daily use.'],
    ],

    'quotes' => [
        [
            'text' => 'We have also been impressed by his ability to take ownership of complex technical responsibilities and approach challenges with both independence and careful consideration.',
            'name' => 'Seyed Mohammad Naser Hosseini',
            'title' => "Managing Director, Hosh Afzar Tose'e Elm",
        ],
        [
            'text' => 'He consistently went above and beyond his defined duties to solve problems and improve work quality.',
            'name' => 'Dr. Javad Zamani',
            'title' => 'Owner, SedayeZarand News Agency',
        ],
    ],

    'journey' => [
        ['year' => '2017', 'title' => 'First Android app', 'line' => 'A news app for SedayeZarand. The start of a contract that still runs. On the side, I started welding a go-kart.', 'image' => 'media/journey/android-2017.jpg', 'alt' => 'An Android emulator running on an old desk setup'],
        ['year' => '2018', 'title' => 'Egg incubators', 'line' => 'Designed my own Arduino Uno boards, built and sold incubators that turn the eggs until they hatch, and finished the go-kart.', 'image' => 'media/journey/iot-2018.jpg', 'alt' => 'A breadboard with a microcontroller, LEDs and wiring'],
        ['year' => '2021', 'title' => 'Newsroom app', 'line' => 'An admin app so editors could publish from anywhere. Started my computer engineering degree.'],
        ['year' => '2022', 'title' => 'First freelance work', 'line' => 'A university\'s student app. Discord and Telegram bots on the side.'],
        ['year' => '2023', 'title' => "Joined Hosh Afzar Tose'e Elm", 'line' => 'Full-stack engineer. A Laravel API contract on the side.'],
        ['year' => '2024', 'title' => 'Giyahban and the forwarding system', 'line' => 'Built automatic forwarding for the news agency, launched an online store, played with Three.js.'],
        ['year' => '2025', 'title' => 'Started building Eshterakyar', 'line' => 'The forwarding system starts turning into my own SaaS. MatnGar ships.'],
        ['year' => '2026', 'title' => 'Eshterakyar launches', 'line' => 'Eshterakyar goes live in June. Finished my degree and moved on from Hosh Afzar Tose\'e Elm to focus on it. Messenger gateways in Go and Python, Simaye Zarand, the live class board, Byroad goes open source.', 'image' => 'media/journey/desk-2026.jpg', 'alt' => 'My desk today: two laptops and two monitors', 'wide' => true],
    ],

    // Links the live-status check may ping (only these).
    'status_links' => [
        'https://eshterakyar.com',
        'https://giyahban.com',
        'https://sedayezarand.ir',
        'https://simayezarandiha.ir',
        'https://github.com/MeysamRezazadeh/byroad',
    ],

    /*
    |--------------------------------------------------------------------------
    | SEO Defaults
    |--------------------------------------------------------------------------
    */

    'seo' => [
        'title_suffix'  => '· Meysam Rezazadeh',
        'description'   => 'Full-stack software engineer in Yerevan, Armenia. I build products end to end: the idea, Flutter apps, Laravel backends, infrastructure and monitoring.',
        'og_image'      => '/og-image.png',
        'twitter_card'  => 'summary_large_image',
    ],

    /*
    |--------------------------------------------------------------------------
    | AI Chatbot
    |--------------------------------------------------------------------------
    */

    'chatbot' => [
        'model'       => 'gpt-4o-mini',  // cost-efficient, fast
        'max_tokens'  => 512,
        'temperature' => 0.3,            // low for factual accuracy
    ],

];