<!DOCTYPE html>
<html lang="{{ $locale['lang'] ?? 'en-US' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
{{--    <meta http-equiv="Content-Security-Policy" content="{{ $header_global_settings['csp'] ?? '' }}">--}}

    <link rel="icon" href="" type="image/svg"/>

    <!-- Fonts -->
{{--    <link rel="preload" href="/fonts/2-c99IRs1JiJN1FRAMjTN5zd9vgsFHX1QjXp8Bte.woff2" as="font" type="font/woff2"--}}
{{--          crossorigin>--}}
{{--    <link rel="preload" href="/css/fonts.css" as="style" onload="this.onload=null;this.rel='stylesheet'">--}}
{{--    <link rel="stylesheet" href="/css/fonts.css" media="print" onload="this.media='all'">--}}

    <style>
        @php
            $file = public_path("css/app.css");
               if (File::exists($file)) {
                   include $file;
               }
        @endphp
    </style>

{{--    @php--}}
{{--        $mainCss = asset('css/pages/' . $slug . '.css');--}}
{{--    @endphp--}}

{{--    <link rel="preload" href="{{ $mainCss }}" as="style" onload="this.onload=null;this.rel='stylesheet'">--}}
{{--    <link rel="stylesheet" href="{{ $mainCss }}" media="print" onload="this.media='all'">--}}
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="{{ $slug }}-page bg-gray-900 text-white">

@sectionMissing('header')
    @include('partials.header')
@else
    @yield('header')
@endif

    <!-- Page Content -->
    <main id="page-content">

        @sectionMissing('content')
            @include('pages.' . $slug)
        @else
            @yield('content')
        @endif
    </main>

    @include('partials.footer')

    @stack('footer_scripts')

</body>

</html>
