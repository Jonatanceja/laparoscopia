<!DOCTYPE html>
<html lang="{{ $page->language ?? 'es' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="canonical" href="{{ $page->getUrl() }}">
        <meta name="description" content="{{ $page->description }}">
        <title>{{ $page->title }}</title>
        <link rel="stylesheet" href="{{ mix('css/main.css', 'assets/build') }}">
        <link href="https://cdn.lineicons.com/5.0/lineicons.css" rel="stylesheet" />
        <link rel="icon" type="image/png" href="/assets/images/favicon/favicon-96x96.png" sizes="96x96" />
        <link rel="icon" type="image/svg+xml" href="/assets/images/favicon/favicon.svg" />
        <link rel="shortcut icon" href="/assets/images/favicon/favicon.ico" />
        <link rel="apple-touch-icon" sizes="180x180" href="/assets/images/favicon/apple-touch-icon.png" />
        <link rel="manifest" href="/assets/images/favicon/site.webmanifest" />

                <!-- HTML Meta Tags -->
                <meta name="description" content="Cirugía Laparoscópica Avanzada.">

                <!-- Facebook Meta Tags -->
                <meta property="og:url" content="https://laparoscopiadrjaviergil.com">
                <meta property="og:type" content="website">
                <meta property="og:title" content="Dr. Francisco Javier Gil Cervantes">
                <meta property="og:description" content="Cirugía Laparoscópica Avanzada.">
                <meta property="og:image" content="https://opengraph.b-cdn.net/production/images/eac3ef02-5b84-4d74-8900-4b29c99500ba.jpg?token=QR8glyLsArxGVh9nTitUlqo7RotPvMHc5ihqd-8m4ZQ&height=630&width=1200&expires=33272464750">
        
                <!-- Twitter Meta Tags -->
                <meta name="twitter:card" content="summary_large_image">
                <meta property="twitter:domain" content="laparoscopiadrjaviergil.com">
                <meta property="twitter:url" content="https://laparoscopiadrjaviergil.com">
                <meta name="twitter:title" content="Dr. Francisco Javier Gil Cervantes">
                <meta name="twitter:description" content="Cirugía Laparoscópica Avanzada.">
                <meta name="twitter:image" content="https://opengraph.b-cdn.net/production/images/eac3ef02-5b84-4d74-8900-4b29c99500ba.jpg?token=QR8glyLsArxGVh9nTitUlqo7RotPvMHc5ihqd-8m4ZQ&height=630&width=1200&expires=33272464750">
        
                <!-- Meta Tags Generated via https://www.opengraph.xyz -->

        <script defer src="{{ mix('js/main.js', 'assets/build') }}"></script>
    </head>
    <body class="text-gray-900 font-sans antialiased poppins-regular">
        @include('_partials.nav2')
        @yield('body')
        @include('_partials.footer')
        <div class="gtranslate_wrapper"></div>
        <div class="gtranslate_wrapper"></div>
        <script>window.gtranslateSettings = {"default_language":"es","native_language_names":true,"languages":["es","en"],"wrapper_selector":".gtranslate_wrapper","alt_flags":{"en":"usa","es":"mexico"}}</script>
        <script src="https://cdn.gtranslate.net/widgets/latest/float.js" defer></script>
    </body>
</html>
