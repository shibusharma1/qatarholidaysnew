@php
    $tours = [
        [
            'title' => 'Doha City Guided Tour Discover Old and...',
            'location' => 'Doha City',
            'description' => 'Home Why booking with Doha Tours & Holidays?...',
            'image' => 'images/topRatedTrips/trip1.webp',
            'time' => '0 - 6 hours',
            'type' => 'City Tour',
            'rating' => 1,
            'reviews' => 0,
            'price' => '50.00',
            'route' => route('tours.doha-guide')
        ],
        [
            'title' => 'Doha Transit Layover Tour – Airport Pickup & Drop-off',
            'location' => 'All trip',
            'description' => 'Home Why booking with Doha Tours & Holidays?...',
            'image' => 'images/topRatedTrips/zekreet-3.jpg',
            'time' => '0 - 6 hours',
            'type' => 'Transit Tour',
            'rating' => 5,
            'reviews' => 0,
            'price' => '70.00',
            'route' => route('tours.doha-guide')
        ],
        [
            'title' => 'Desert Safari',
            'location' => 'All trip',
            'description' => 'Home Why booking with Doha Tours & Holidays?...',
            'image' => 'images/topRatedTrips/DST3.jpg',
            'time' => '0 - 6 hours',
            'type' => 'Transit Tour',
            'rating' => 0,
            'reviews' => 0,
            'price' => '70.00',
            'route' => route('tours.doha-guide')
        ],
        [
            'title' => 'Doha skyline',
            'location' => 'All trip',
            'description' => 'Home Why booking with Doha Tours & Holidays?...',
            'image' => 'images/topRatedTrips/Doha-Skyline.webp',
            'time' => '0 - 6 hours',
            'type' => 'Transit Tour',
            'rating' => 3,
            'reviews' => 0,
            'price' => '100.00',
            'route' => route('tours.doha-guide')
        ],
        [
            'title' => 'Trip 2',
            'location' => 'All trip',
            'description' => 'Home Why booking with Doha Tours & Holidays?...',
            'image' => 'images/topRatedTrips/trip1.webp',
            'time' => '0 - 6 hours',
            'type' => 'Transit Tour',
            'rating' => 2,
            'reviews' => 0,
            'price' => '100.00',
            'route' => route('tours.doha-guide')
        ],
    ];
@endphp

<section class="bg-gray-100 py-20 " x-data="{ openModal: false }">
    
    <div class="max-w-8xl mx-auto px-6 md:px-12 lg:px-20">

        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 gap-4">
            <h2 class="text-3xl md:text-4xl font-semibold text-gray-900" data-aos="fade-up">Top Rated Trips</h2>
            <div class="flex items-center gap-4 w-full md:w-auto justify-between md:justify-end">
                <button @click="openModal = true"
                    class="text-red-500 hover:text-red-600 font-medium underline text-lg decoration-1 underline-offset-4">View
                    all tours</button>
                <div class="flex gap-2">
                    <button
                        class="w-10 h-10 rounded-full border border-gray-300 flex items-center justify-center hover:bg-white shadow-sm transition"><svg
                            class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg></button>
                    <button
                        class="w-10 h-10 rounded-full border border-gray-300 flex items-center justify-center hover:bg-white shadow-sm transition"><svg
                            class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg></button>
                </div>
            </div>
        </div>

        <div class="overflow-hidden relative" data-aos="fade-up">
            <div class="flex gap-4 md:gap-8 w-max animate-scroll hover:[animation-play-state:paused] py-4">
                @for($i = 0; $i < 2; $i++)
                    @foreach($tours as $tour)
                        <a href="{{ $tour['route'] }}"
                            class="w-[280px] h-[520px] md:w-[320px] bg-white rounded-2xl shadow-sm flex flex-col overflow-hidden">
                            <div class="relative w-full aspect-[5/4] overflow-hidden">
                                <img src="{{ $tour['image'] }}" class="w-full h-full object-cover">
                            </div>
                            <div class="p-4 flex flex-col flex-grow">
                                <h3 class="font-medium text-black text-xl mb-2 line-clamp-2">{{ $tour['title'] }}</h3>
                                <div class="flex  items-center gap-4 text-lg text-gray-600 mb-4">
                                    <div class="flex gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                        </svg>
                                        <span class="flex">
                                            {{ $tour['location'] }}</span>
                                    </div>
                                    <div class="flex gap-1 items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="flex size-5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                        </svg>
                                        <span>{{ $tour['time'] }}</span>
                                        
                                    </div>
                                   
                                </div>
                                 <div class="flex  items-center gap-4 text-lg text-gray-600 mb-4">
                                    <span >{{ $tour['description'] }}</span>
                                 </div>
                                <div class="mt-auto pt-4 border-t flex justify-between items-center">
                                    <span class="text-xl font-bold text-black">${{ $tour['price'] }}</span>
                                </div>
                                
                            </div>
                        </a>
                    @endforeach
                @endfor
            </div>
        </div>
    </div>

    <template x-teleport="body">
        <div x-show="openModal" class="fixed inset-0 z-[100] flex items-center justify-center p-4" x-cloak>
            <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="openModal = false"></div>
            <div class="bg-white rounded-3xl shadow-2xl relative w-full max-w-5xl max-h-[90vh] overflow-y-auto p-8">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">All Tours</h2>
                    <button @click="openModal = false" class="p-2 hover:bg-gray-100 rounded-full"><svg class="w-6 h-6"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg></button>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($tours as $tour)
                        <a href="{{ $tour['route'] }}" class="bg-white rounded-2xl border p-2">
                            <img src="{{ $tour['image'] }}" class="w-full h-40 object-cover rounded-xl mb-4">
                            <h4 class="font-bold text-sm">{{ $tour['title'] }}</h4>
                            <p class="text-lg font-bold text-red-600">${{ $tour['price'] }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </template>
</section>

<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        AOS.init({ duration: 800, once: true });
        document.getElementById('mobile-toggle')?.addEventListener('click', function () {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    });
</script>
