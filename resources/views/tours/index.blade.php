<x-front-layout title="Tours Detail">

    <div x-data="tourFilter()" x-init="init()">

        {{-- HERO SECTION --}}
        <section class="relative">

            <div class="w-full h-36 bg-white">
                @include('layouts.partials.header')
            </div>

            <img src="/images/Tour/archive-trips.jpg" class="w-full h-[320px] object-cover object-center">

            <div class="absolute top-52 inset-x-0">
                <div class="max-w-7xl mx-auto text-white">

                    <p class="text-sm my-4">
                        <a href="/">Home</a> > Private tour
                    </p>

                    <h1 class="text-4xl font-bold mb-6">
                        Private tour
                    </h1>

                    {{-- SEARCH BOX --}}
                    <div class="bg-white rounded-full shadow-lg py-2 flex items-center px-5 w-full md:w-[950px]">

                        {{-- WHERE --}}
                        <div class="flex items-center pr-4 border-r w-1/3">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.2"
                                stroke="currentColor" class="size-8 text-black">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                            </svg>

                            <div class="flex flex-col w-full">
                                <span class="text-sm font-medium text-black pl-3">Where</span>
                                <input type="text" placeholder="Where to?" x-model="search"
                                    @input.debounce.300ms="applyFilters()"
                                    class="text-gray-400 text-[16px] py-0 outline-none border-none focus:ring-0">
                            </div>
                        </div>

                        {{-- DATE --}}
                        <div class="relative flex items-center px-4 border-r w-1/3">
                            <!-- Calendar Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.2"
                                stroke="currentColor" class="size-8 text-black">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                            </svg>


                            <div class="flex flex-col w-full">

                                <span class=" pl-3 text-sm font-medium text-black">
                                    Date Singer
                                </span>

                                <!-- Date Input -->
                                <input type="text" id="travelDate" placeholder="Select travel dates"
                                    class="outline-none border-none focus:ring-0 text-[16px] py-0 text-gray-400 bg-transparent cursor-pointer w-full"
                                    readonly>

                            </div>
                            <!-- Clear Button -->
                            <button type="button" id="clearDate"
                                class="absolute right-2 top-3 text-gray-600 hover:text-red-800 text-lg">
                                ✕
                            </button>

                        </div>

                        {{-- GUESTS --}}
                        <div class="flex items-center px-4 w-1/3">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.2"
                                stroke="currentColor" class="size-8 text-black">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                            </svg>

                            <div class="flex flex-col w-full">
                                <span class="text-sm font-medium text-black pl-3">Who</span>
                                <input type="text" x-model="guests" placeholder="Number of guests"
                                    class="outline-none focus:ring-0 border-none text-[16px] text-gray-400 w-full bg-transparent">
                            </div>
                        </div>

                        {{-- SEARCH BUTTON --}}
                        <button
                            class="ml-4 bg-red-700 hover:bg-red-800 text-white rounded-full w-12 h-12 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>

                        </button>


                    </div>

                </div>
            </div>

        </section>

        <script>

            flatpickr("#travelDate", {

                minDate: "today",    // prevent past dates
                dateFormat: "d M Y", // UI format
                disableMobile: true, // use same calendar on mobile

            });

            document.getElementById("clearDate").addEventListener("click", function () {
                document.getElementById("travelDate").value = "";
            });

        </script>
        <style>
            .flatpickr-calendar {
                border-radius: 16px;
                box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
            }

            .flatpickr-day.selected {
                background: black;
                border-color: black;
            }

            .flatpickr-day.startRange,
            .flatpickr-day.endRange {
                background: black;
                border-color: black;
            }
        </style>



        {{-- FILTER SECTION --}}
        <section class="max-w-7xl mx-auto px-6 py-8">

            <div class="flex flex-wrap gap-3 items-center justify-between">

                <div class="flex gap-3 flex-wrap">

                    {{-- PRICE FILTER --}}
                    <div x-data="{open:false}" class="relative">

                        <button @click="open=!open"
                            class="px-5 py-2 border rounded-full flex items-center gap-2 bg-white shadow">
                            Price
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>

                        </button>

                        <div x-show="open" @click.outside="open=false"
                            class="absolute mt-3 w-80 bg-white rounded-2xl shadow-xl p-6 z-50">

                            <!-- Slider -->
                            <div class="relative mb-6">

                                <div class="h-1 bg-gray-200 rounded"></div>

                                <div class="absolute top-0 h-1 bg-red-800 rounded"
                                    :style="'left:' + percent(priceMin) + '%; right:' + (100 - percent(priceMax)) + '%'">
                                </div>

                                <!-- MIN -->
                                <input type="range" min="0" max="350" step="1" x-model="priceMin"
                                    @input="priceMin = Math.min(priceMin, priceMax - 1); applyFilters()"
                                    class="range-slider">

                                <!-- MAX -->
                                <input type="range" min="0" max="350" step="1" x-model="priceMax"
                                    @input="priceMax = Math.max(priceMax, priceMin + 1); applyFilters()"
                                    class="range-slider">

                            </div>
                            <!-- Price Inputs -->
                            <div class="flex gap-4">

                                <div class="flex-1">
                                    <label class="text-sm text-gray-500">Min. price</label>

                                    <input type="number" x-model="priceMin" @input="applyFilters()"
                                        class="w-full border rounded-lg p-2 mt-1">
                                </div>

                                <div class="flex-1">
                                    <label class="text-sm text-gray-500">Max. price</label>

                                    <input type="number" x-model="priceMax" @input="applyFilters()"
                                        class="w-full border rounded-lg p-2 mt-1">
                                </div>

                            </div>



                        </div>

                    </div>


                    {{-- TYPES --}}
                    <div x-data="{open:false}" class="relative">

                        <button @click="open=!open"
                            class="flex items-center gap-2 px-4 py-2 border rounded-full bg-white hover:bg-gray-50">
                            Types
                            <svg :class="{ 'rotate-180': typeOpen }" class="w-5 h-5 transition-transform duration-300"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>


                        <div x-show="open" @click.outside="open=false"
                            class="absolute mt-3 w-60 bg-white border rounded-xl shadow-lg p-4 space-y-3 z-50">

                            <template x-for="type in types">

                                <label class="flex items-center gap-3 cursor-pointer">

                                    <input type="checkbox" @change="toggleFilter(selectedTypes,type)"
                                        class="accent-red-700">

                                    <span x-text="type"></span>

                                </label>

                            </template>

                        </div>

                    </div>


                    {{-- FILTER SIDEBAR BUTTON --}}
                    <div x-data="{filterOpen:false}" x-effect="document.body.classList.toggle('overflow-hidden',filterOpen)"
                        x-cloak>

                        <button @click="filterOpen=true"
                            class="flex items-center gap-2 px-4 py-2 border rounded-full bg-white hover:bg-gray-50">
                            Filter
                        </button>
                        <!-- Background Overlay -->
                        <div x-show="filterOpen" x-transition.opacity @click="filterOpen=false"
                            class="fixed inset-0 bg-black/40 z-40">
                        </div>
                        <!-- sidebar -->
                        <div x-show="filterOpen" x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="-translate-x-full opacity-0"
                            x-transition:enter-end="translate-x-0 opacity-100"
                            x-transition:leave="transition ease-in duration-250"
                            x-transition:leave-start="translate-x-0 opacity-100"
                            x-transition:leave-end="-translate-x-full opacity-0"
                            class="fixed top-0 left-0 h-full w-80 bg-white shadow-xl z-50 p-6 overflow-y-auto">

                            <h2 class="text-xl font-semibold mb-6">Filters</h2>

                            <!-- Price Range -->
                            <div x-data="{open:true}" class="border-b pb-6 mb-6">

                                <!-- Header -->
                                <div class="flex justify-between items-center cursor-pointer" @click="open=!open">

                                    <h3 class="text-lg font-semibold">Price range</h3>

                                    <svg :class="{ 'rotate-180': open }" class="w-5 h-5 transition-transform duration-300"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>

                                </div>

                                <!-- Slider -->
                                <div x-show="open" x-transition class="mt-6">

                                    <div class="relative mb-6">

                                        <div class="h-1 bg-gray-200 rounded"></div>

                                        <div class="absolute top-0 h-1 bg-red-800 rounded"
                                            :style="'left:' + percent(priceMin) + '%; right:' + (100 - percent(priceMax)) + '%'">
                                        </div>

                                        <!-- MIN -->
                                        <input type="range" min="0" max="350" step="1" x-model="priceMin"
                                            @input="priceMin = Math.min(priceMin, priceMax - 1); applyFilters()"
                                            class="range-slider">

                                        <!-- MAX -->
                                        <input type="range" min="0" max="350" step="1" x-model="priceMax"
                                            @input="priceMax = Math.max(priceMax, priceMin + 1); applyFilters()"
                                            class="range-slider">

                                    </div>

                                    <!-- Inputs -->
                                    <div class="flex gap-4">

                                        <div class="flex-1">
                                            <label class="text-sm text-gray-500">Min. price</label>

                                            <input type="number" x-model="priceMin" @input="applyFilters()"
                                                class="w-full border rounded-lg p-2 mt-1">
                                        </div>

                                        <div class="flex-1">
                                            <label class="text-sm text-gray-500">Max. price</label>

                                            <input type="number" x-model="priceMax" @input="applyFilters()"
                                                class="w-full border rounded-lg p-2 mt-1">
                                        </div>

                                    </div>

                                </div>

                            </div>


                            {{-- ACTIVITIES --}}
                            <div x-data="{
                                            activityOpen:true,
                                            showAll:false }" class="border-b pb-6 mb-6">

                                <!-- Header -->
                                <div class="flex justify-between items-center cursor-pointer"
                                    @click="activityOpen = !activityOpen">

                                    <h3 class="text-lg font-semibold">Activities</h3>

                                    <svg :class="{ 'rotate-180': activityOpen }"
                                        class="w-5 h-5 transition-transform duration-300" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>

                                </div>


                                <!-- Activities List -->
                                <div x-show="activityOpen" x-transition class="mt-5 space-y-4">

                                    <template x-for="(activity,index) in activities" :key="index">

                                        <label x-show="showAll || index < 5" class="flex items-center gap-3 cursor-pointer">

                                            <input type="checkbox" class="w-4 h-4 accent-red-700"
                                                @change="toggleFilter(selectedActivities,activity)">

                                            <span x-text="activity"></span>

                                        </label>

                                    </template>


                                    <!-- See More -->
                                    <button x-show="!showAll" @click="showAll = true"
                                        class="text-red-700 text-sm font-medium">

                                        See more
                                    </button>


                                    <!-- See Less -->
                                    <button x-show="showAll" @click="showAll = false"
                                        class="text-red-700 text-sm font-medium">

                                        See less
                                    </button>

                                </div>
                            </div>

                            <!-- Duration Filter -->
                            <div x-data="{
                                            durationOpen:true,
                                            showAll:false,
                                        }" class="border-b pb-6 mb-6">

                                <!-- Header -->
                                <div class="flex justify-between items-center cursor-pointer"
                                    @click="durationOpen = !durationOpen">

                                    <h3 class="text-lg font-semibold">Time of Day</h3>

                                    <svg :class="{ 'rotate-180': durationOpen }"
                                        class="w-5 h-5 transition-transform duration-300" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>

                                </div>


                                <!-- duration List -->
                                <div x-show="durationOpen" x-transition class="mt-5 space-y-4">

                                    <template x-for="(time,index) in times" :key="index">

                                        <label x-show="showAll || index < 5" class="flex items-center gap-3 cursor-pointer">

                                            <input type="checkbox" class="w-4 h-4 accent-red-700" @change="
                                                        toggleFilter(selectedTimes,time)">

                                            <span x-text="time"></span>

                                        </label>

                                    </template>

                                </div>

                            </div>

                            <!-- Languages -->
                            <div x-data="{
                                            languageOpen:true,
                                            showAll:false,
                                        }" class="border-b pb-6 mb-6">

                                <!-- Header -->
                                <div class="flex justify-between items-center cursor-pointer"
                                    @click="languageOpen = !languageOpen">

                                    <h3 class="text-lg font-semibold">Time of Day</h3>

                                    <svg :class="{ 'rotate-180': languageOpen }"
                                        class="w-5 h-5 transition-transform duration-300" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>

                                </div>


                                <!-- language List -->
                                <div x-show="languageOpen" x-transition class="mt-5 space-y-4">

                                    <template x-for="(language,index) in languages" :key="index">

                                        <label x-show="showAll || index < 5" class="flex items-center gap-3 cursor-pointer">

                                            <input type="checkbox" class="w-4 h-4 accent-red-700" @change="
                                                        toggleFilter(selectedLanguages,language)">

                                            <span x-text="language"></span>

                                        </label>

                                    </template>

                                </div>

                            </div>

                        </div>

                    </div>


                    <span class="text-gray-500 text-sm" x-text="filteredTours.length + ' tours found'">
                    </span>

                </div>


                <select @change="sortTours($event.target.value)" class="border px-4 py-2 rounded-full text-sm">

                    <option value="">Sort by</option>
                    <option value="low">Price Low → High</option>
                    <option value="high">Price High → Low</option>

                </select>

            </div>

        </section>

        <style>
            .range-slider {
                position: absolute;
                width: 100%;
                top: -6px;
                pointer-events: none;
                appearance: none;
                background: none;
            }

            .range-slider::-webkit-slider-thumb {
                pointer-events: auto;
                appearance: none;
                height: 18px;
                width: 18px;
                border-radius: 50%;
                background: white;
                border: 2px solid #8b0f2c;
                cursor: pointer;
            }

            .range-slider::-moz-range-thumb {
                pointer-events: auto;
            }
        </style>



        {{-- TOUR CARDS --}}
        <section class="max-w-7xl mx-auto px-6 pb-16">

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">

                <template x-for="tour in filteredTours" :key="tour.id">

                    <div class="bg-white rounded-xl shadow hover:shadow-lg transition" data-aos="fade-up">

                        <div class="relative">

                            <img :src="tour.image" class="w-full h-48 object-cover rounded-t-xl">

                            <button class="absolute top-3 right-3 bg-white rounded-full p-2 shadow">
                                ♡
                            </button>

                        </div>

                        <div class="p-4">

                            <p class="text-xs text-gray-500 mb-1">
                                ⭐ 0 (0) ·
                                <span x-text="tour.location"></span>
                            </p>

                            <h3 class="font-semibold text-gray-800 mb-2" x-text="tour.title">
                            </h3>

                            <p class="text-sm text-gray-500 mb-3" x-text="tour.description">
                            </p>

                            <p class="text-red-500 font-semibold">

                                from $
                                <span x-text="tour.price"></span>

                                <span class="text-gray-500 text-sm font-normal">
                                    / person
                                </span>

                            </p>

                        </div>

                    </div>

                </template>

            </div>

        </section>

    </div>

    {{-- SCRIPTS --}}
    <script>

        function tourFilter() {

            return {

                search: "",
                guests: "",
                priceMin: 0,
                priceMax: 350,
                percent(value) {
                    return (value / 350) * 100
                },

                selectedTypes: [],
                selectedActivities: [],
                selectedTimes: [],
                selectedLanguages: [],

                types: [
                    "Group tour",
                    "Private tour",
                    "Sharing tour",
                    "Multi-day tour"
                ],

                activities: [
                    "Desert Safari",
                    "Dhow Cruise",
                    "Souq Waqif",
                    "Museum of Islamic Art",
                    "National Museum of Qatar"
                ],

                times: [
                    "Morning",
                    "Afternoon",
                    "Evening"
                ],

                languages: [
                    "English",
                    "French",
                    "German",
                    "Spanish",
                    "Chinese"
                ],

                tours: [],
                filteredTours: [],

                init() {

                    this.tours = [

                        {
                            id: 1,
                            title: "Northern Qatar Tour",
                            location: "Al Zubara Fort",
                            description: "Explore historical places of Qatar",
                            price: 70,
                            type: "Private tour",
                            activity: "Museum of Islamic Art",
                            time: "Morning",
                            language: "English",
                            image: "/images/topRatedTrips/Qatar North and West Discovery Tour With Museum, Culture and Heritage Stops.jpg"
                        },

                        {
                            id: 2,
                            title: "Desert Safari",
                            location: "Doha",
                            description: "Adventure desert safari",
                            price: 120,
                            type: "Group tour",
                            activity: "Desert Safari",
                            time: "Evening",
                            language: "French",
                            image: "/images/popularActivities/camel Riding.jpg"
                        },

                        {
                            id: 3,
                            title: "Doha Cruise",
                            location: "Souq Waqif",
                            description: "Luxury dhow cruise",
                            price: 80,
                            type: "Sharing tour",
                            activity: "Dhow Cruise",
                            duration: "Evening",
                            language: "English",
                            image: "/images/transfers/ship.jpg"
                        },

                        {
                            id: 4,
                            title: "City Tour",
                            location: "Doha",
                            description: "Discover city attractions",
                            price: 95,
                            type: "Group tour",
                            activity: "Souq Waqif",
                            time: "Afternoon",
                            language: "German",
                            image: "/images/topRatedTrips/zekreet-3.jpg"
                        }

                    ]

                    this.filteredTours = this.tours

                },

                toggleFilter(array, value) {

                    if (array.includes(value)) {
                        array.splice(array.indexOf(value), 1)
                    } else {
                        array.push(value)
                    }

                    this.applyFilters()

                },

                applyFilters() {

                    this.filteredTours = this.tours.filter(tour => {

                        let priceMatch =
                            tour.price >= this.priceMin &&
                            tour.price <= this.priceMax

                        let typeMatch =
                            this.selectedTypes.length === 0 ||
                            this.selectedTypes.includes(tour.type)

                        let activityMatch =
                            this.selectedActivities.length === 0 ||
                            this.selectedActivities.includes(tour.activity)

                        let timeMatch =
                            this.selectedTimes.length === 0 ||
                            this.selectedTimes.includes(tour.time)

                        let languageMatch =
                            this.selectedLanguages.length === 0 ||
                            this.selectedLanguages.includes(tour.language)

                        let searchMatch =
                            this.search == "" ||
                            tour.location.toLowerCase().includes(this.search.toLowerCase())

                        return priceMatch && typeMatch && activityMatch && timeMatch && languageMatch && searchMatch

                    })

                },

                sortTours(type) {

                    if (type == "low") {
                        this.filteredTours.sort((a, b) => a.price - b.price)
                    }

                    if (type == "high") {
                        this.filteredTours.sort((a, b) => b.price - a.price)
                    }

                }

            }

        }

    </script>

    {{-- @endsection --}}
</x-front-layout>