<x-front-layout>
    <x-slot name="title">
        Doha City Tour
    </x-slot>

    @php
        $images = [
            '/images/topRatedTrips/trip1.webp',
            '/images/topRatedTrips/Doha-Skyline.webp',
            '/images/topRatedTrips/DST3.jpg',
            '/images/topRatedTrips/zekreet-3.jpg',
            '/images/topRatedTrips/trip1.webp'
        ];
    @endphp

    {{-- Header --}}
    @include('layouts.partials.header')

    <div x-data="gallery()" class="bg-gray-50 py-8">

        <div class="max-w-6xl mx-auto px-4">

            {{-- BREADCRUMB --}}
            <p class="text-sm text-gray-500 mb-3">
                Home > Tours > Doha City Tour
            </p>

            {{-- TITLE --}}
            <h1 class="text-3xl font-semibold mb-2">
                5-Hour Doha City Tour with Traditional Dhow Boat Ride – Explore Qatar’s Highlights
            </h1>

            <p class="text-gray-500 mb-6">
                Flag Plaza • Katara Cultural Village • Mina District • Souq Waqif
            </p>

            {{-- IMAGE GALLERY --}}
            <div class="grid lg:grid-cols-3 gap-4 mb-10">
                <div class="lg:col-span-2">
                    <img src="{{$images[0]}}" @click="open(0)"
                        class="w-full h-[420px] object-cover rounded-xl cursor-pointer">
                </div>

                <div class="grid grid-cols-2 gap-3">

                    <img src="{{$images[1]}}" @click="open(1)"
                        class="h-[200px] w-full object-cover rounded-xl cursor-pointer">

                    <img src="{{$images[2]}}" @click="open(2)"
                        class="h-[200px] w-full object-cover rounded-xl cursor-pointer">

                    <img src="{{$images[3]}}" @click="open(3)"
                        class="h-[200px] w-full object-cover rounded-xl cursor-pointer">

                    <div class="relative">
                        <img src="{{$images[4]}}" class="h-[200px] w-full object-cover rounded-xl">

                        <button @click="open(4)"
                            class="absolute inset-0 bg-black/40 flex items-center justify-center text-white font-semibold rounded-xl">
                            All photos
                        </button>
                    </div>

                </div>
            </div>

            {{-- MAIN GRID --}}
            <div class="grid lg:grid-cols-3 gap-10">

                {{-- LEFT CONTENT --}}
                <div class="lg:col-span-2">

                    {{-- OVERVIEW --}}
                    <h2 class="text-xl font-semibold mb-3">Overview</h2>

                    <div class="grid grid-cols-2 gap-6 mb-6 text-base">
                        <p class="text-gray-600">Duration : <span class="font-medium">0-4 hours</span></p>
                        <p class="text-gray-600">Travelers: <span class="font-medium">2-12 guests</span></p>
                        <p class="text-gray-600">Tour Type: <span class="font-medium">Private / Sharing</span></p>
                        <p class="text-gray-600">Language: <span class="font-medium">English / Hindi</span></p>
                    </div>

                    <p class="text-gray-600 mb-6">
                        Experience the perfect mix of tradition, culture, and modern architecture on this guided Doha city tour.
                    </p>

                    {{-- HIGHLIGHTS --}}
                    <h2 class="text-xl font-semibold mb-3">Highlights</h2>
                    <ul class="space-y-2 text-gray-600 mb-8">
                        <li>✔ Museum of Islamic Art photo stop</li>
                        <li>✔ Souq Waqif market</li>
                        <li>✔ Dhow boat ride</li>
                    </ul>

                </div>

            </div>

        </div>

    </div>

</x-front-layout>