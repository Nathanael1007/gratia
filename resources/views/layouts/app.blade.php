<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Gratia Choir - UKM Paduan Suara Universitas Katolik Soegijapranata. {{ $settings['tagline'] ?? 'Singing for His Grace' }}">
    <meta name="keywords" content="Gratia Choir, Paduan Suara, Soegijapranata Catholic University, UKM, Semarang, Choir">
    <meta name="author" content="UKM Gratia Choir">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:title" content="Gratia Choir - {{ $settings['tagline'] ?? 'Singing for His Grace' }}">
    <meta property="og:description" content="Website Resmi UKM Paduan Suara Gratia Choir Universitas Katolik Soegijapranata">
    <meta property="og:image" content="{{ asset('images/logo/gratia.jpg') }}">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url('/') }}">
    <meta name="twitter:title" content="Gratia Choir - {{ $settings['tagline'] ?? 'Singing for His Grace' }}">
    <meta name="twitter:description" content="Website Resmi UKM Paduan Suara Gratia Choir Universitas Katolik Soegijapranata">
    <meta name="twitter:image" content="{{ asset('images/logo/gratia.jpg') }}">

    <!-- Favicon -->
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo/gratia.jpg') }}">

    <title>Gratia Choir - {{ $settings['tagline'] ?? 'Singing for His Grace' }}</title>

    <!-- Schema.org JSON-LD -->
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "MusicGroup",
        "name": "Gratia Choir",
        "alternateName": "UKM Gratia Choir SCU",
        "url": "{{ url('/') }}",
        "logo": "{{ asset('images/logo/gratia.jpg') }}",
        "description": "UKM Paduan Suara Universitas Katolik Soegijapranata",
        "parentOrganization": {
            "@@type": "EducationalOrganization",
            "name": "Universitas Katolik Soegijapranata",
            "url": "https://www.unika.ac.id"
        }
    }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
</head>
<body class="bg-white text-[#1A1A1A] antialiased selection:bg-[#862B7A] selection:text-white">
    <div id="scroll-progress" class="fixed top-0 left-0 h-[2.5px] w-0 bg-gradient-to-r from-[#862B7A] to-[#FFBC01] z-[60] transition-[width] duration-75 pointer-events-none"></div>
    <x-navbar :settings="$settings" />

    <main id="main-content">
        {{ $slot }}
    </main>

    <x-footer :settings="$settings" />

    @stack('scripts')
</body>
</html>
