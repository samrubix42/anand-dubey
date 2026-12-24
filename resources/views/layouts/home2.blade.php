<!DOCTYPE html>
<html lang="en-IN">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="theme-color" content="#111111">

        @php
            $seo ??= new \App\Support\Seo(
                title: $title ?? config('seo.site_name'),
                description: \App\Support\Profile::SUMMARY,
                canonical: url()->current(),
            );
        @endphp
        @include('partials.seo.head', ['seo' => $seo])

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400..500&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .font-warikoo-sans {
                font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif;
            }

            .font-warikoo-display {
                font-family: 'DM Sans', ui-sans-serif, system-ui, sans-serif;
            }
        </style>

        @livewireStyles
    </head>
    <body class="font-warikoo-sans bg-neutral text-on-surface antialiased">
        {{ $slot }}

        @livewireScripts
    </body>
</html>
