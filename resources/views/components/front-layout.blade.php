<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Home - Qatar Holidays DMC' }}</title>

    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .hero {
            position: relative;
            height: 100vh;
            display: flex;
            overflow: hidden;
        }

        /* LEFT WHITE PANEL */
        .hero-left {
            position: relative;
            width: 45%;
            background: #ffffff;
            z-index: 2;
        }

        /* CURVE SHAPE */
        .hero-left::after {
            content: "";
            position: absolute;
            right: -120px;
            width: 300px;
            height: 150%;
            background: #ffffff;
            border-radius: 0 100% 100% 0;
            z-index: 2;
        }

        /* RIGHT IMAGE PANEL */
        .hero-right {
            width: 55%;
            background-image: url('{{ asset('images/hero-right.jpg') }}');
            background-size: cover;
            background-position: center;
        }

        /* Responsive Adjustments */
        @media (max-width: 1024px) {
            .hero {
                height: auto;
                flex-direction: column;
            }

            .hero-left,
            .hero-right {
                width: 100% !important;
            }

            .hero-left::after {
                display: none;
            }

            .hero-right {
                height: 400px;
            }

            .left-about,
            .right-about {
                mask: none !important;
            }
        }

        .left-about {
            --c: 70px;
            mask: radial-gradient(var(--c) 60% at right, #0000 calc(100% - 1px), #000);
        }

        .right-about {
            --c: 70px;
            mask: radial-gradient(var(--c) 60% at left, #0000 calc(100% - 1px), #000);
        }


        .animate-scroll {
            animation: scroll 10s linear infinite;
        }

        .activityCard {
            --c: 20px;
            mask: radial-gradient(var(--c) 60% at right, #0000 calc(100% - 1px), #000);
        }

        .curved-image {
            --c: 120px;
            /* curve size */
            mask: radial-gradient(var(--c) 80% at left,
                    transparent calc(100% - 2px),
                    black 100%);
            -webkit-mask: radial-gradient(var(--c) 80% at left,
                    transparent calc(100% - 2px),
                    black 100%);
        }
    </style>
    
</head>

<body class="bg-white text-gray-800">

    {{-- Header --}}
    @include('layouts.partials.header')

    {{-- Page Content --}}
    <main>
        {{ $slot }}
    </main>
      {{-- footer --}}
    @include('layouts.partials.footer')

    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init();
</script>
</body>

</html>
