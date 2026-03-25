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

    <div class="w-full h-36 bg-white">
        @include('layouts.partials.header')
    </div>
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

                    {{-- OVERVIEW INFO --}}
                    <div class="grid grid-cols-2 gap-6 mb-6 text-base">

                        <div class="flex gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            <p class="text-gray-600">Duration : <span class="font-medium">0-4 hours</span> </p>
                        </div>

                        <div class="flex gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                            </svg>

                            <p class="text-gray-600">Travelers: <span class="font-medium">2-12 guests</span></p>
                        </div>

                        <div class="flex gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m7.875 14.25 1.214 1.942a2.25 2.25 0 0 0 1.908 1.058h2.006c.776 0 1.497-.4 1.908-1.058l1.214-1.942M2.41 9h4.636a2.25 2.25 0 0 1 1.872 1.002l.164.246a2.25 2.25 0 0 0 1.872 1.002h2.092a2.25 2.25 0 0 0 1.872-1.002l.164-.246A2.25 2.25 0 0 1 16.954 9h4.636M2.41 9a2.25 2.25 0 0 0-.16.832V12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 12V9.832c0-.287-.055-.57-.16-.832M2.41 9a2.25 2.25 0 0 1 .382-.632l3.285-3.832a2.25 2.25 0 0 1 1.708-.786h8.43c.657 0 1.281.287 1.709.786l3.284 3.832c.163.19.291.404.382.632M4.5 20.25h15A2.25 2.25 0 0 0 21.75 18v-2.625c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125V18a2.25 2.25 0 0 0 2.25 2.25Z" />
                            </svg>

                            <p class="text-gray-600">Tour Type: <span class="font-medium">Private / Sharing</span></p>
                        </div>

                        <div class="flex gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418" />
                            </svg>

                            <p class="text-gray-600">Language: <span class="font-medium">English / Hindi</span></p>
                        </div>

                    </div>


                    <p class="text-gray-600 mb-6">
                        Experience the perfect mix of tradition, culture, and modern architecture on this guided Doha city
                        tour.
                        Discover Doha’s iconic landmarks, vibrant markets, scenic waterfronts, and unique photo locations.
                    </p>



                    {{-- HIGHLIGHTS --}}
                    <h2 class="text-xl font-semibold mb-3">Highlights</h2>

                    <ul class="space-y-2 text-gray-600 mb-8">

                        <li>✔ Museum of Islamic Art photo stop</li>
                        <li>✔ National Museum of Qatar visit</li>
                        <li>✔ Explore Souq Waqif market</li>
                        <li>✔ Traditional Dhow boat ride</li>
                        <li>✔ Drive along Doha Corniche</li>
                        <li>✔ Visit Katara Cultural Village</li>
                        <li>✔ Explore Pearl Qatar island</li>

                    </ul>



                    {{-- INCLUDES / EXCLUDES --}}
                    <h2 class="text-xl font-semibold mb-4">Includes / Excludes</h2>

                    <div class="grid md:grid-cols-2 gap-6 mb-8">

                        <ul class="space-y-2">
                            <li class="text-green-600">✔ Licensed tour guide</li>
                            <li class="text-green-600">✔ Air-conditioned vehicle</li>
                            <li class="text-green-600">✔ Pickup & drop-off</li>
                            <li class="text-green-600">✔ Bottled water</li>
                        </ul>

                        <ul class="space-y-2">
                            <li class="text-red-500">✖ Meals</li>
                            <li class="text-red-500">✖ Personal expenses</li>
                        </ul>

                    </div>



                    {{-- CANCELLATION --}}
                    <h2 class="text-xl font-semibold mb-3">Cancellation policy</h2>

                    <p class="text-gray-600 mb-10">
                        Cancel up to 24 hours in advance for a full refund.
                    </p>



                    {{-- FAQ --}}
                    <h2 class="text-xl font-semibold mb-4">Frequently asked questions</h2>

                    <div x-data="{faq1:false,faq2:false}" class="space-y-3 mb-10">

                        <div class="border rounded-lg">

                            <button @click="faq1=!faq1" class="w-full flex justify-between p-4 font-medium">

                                Good to know
                                <span>+</span>

                            </button>

                            <div x-show="faq1" class="p-4 text-gray-600 text-sm">
                                Wear comfortable clothing and bring sunscreen.
                            </div>

                        </div>


                        <div class="border rounded-lg">

                            <button @click="faq2=!faq2" class="w-full flex justify-between p-4 font-medium">

                                Optional Add-on
                                <span>+</span>

                            </button>

                            <div x-show="faq2" class="p-4 text-gray-600 text-sm">
                                You can add dhow cruise and dinner experiences.
                            </div>

                        </div>

                    </div>



                    {{-- EXTRA SERVICES --}}
                    <h2 class="text-xl font-semibold mb-4">Extra Services</h2>

                    <div class="grid md:grid-cols-3 gap-6 mb-12">

                        <div class="border rounded-xl p-5">
                            <p class="font-medium">Other Language Guide</p>
                            <p class="text-gray-500 text-sm">15$ / person</p>
                        </div>

                        <div class="border rounded-xl p-5">
                            <p class="font-medium">Arabic Head Scarf</p>
                            <p class="text-gray-500 text-sm">15$ / person</p>
                        </div>

                        <div class="border rounded-xl p-5">
                            <p class="font-medium">Arabic Meal Set</p>
                            <p class="text-gray-500 text-sm">20$ / person</p>
                        </div>

                    </div>

                </div>



                {{-- BOOKING SIDEBAR --}}
                <div>
                    <div class="sticky top-24 w-96">

                        <div class="bg-white rounded-xl shadow-md p-6">

                            <p class="text-gray-400 mb-1">from</p>

                            <h2 class="text-3xl font-bold mb-6">
                                70$
                                <span class="text-sm font-normal">/person</span>
                            </h2>
                            <div x-data="guestDropdown()"
                                class="grid grid-cols-1 md:grid-cols-2 border divide-x divide-gray-400 rounded-lg px-2 py-2 items-center justify-center mb-2">
                                <input type="text" id="travelDate" placeholder="Date"
                                    class=" bg-transparent cursor-pointer border-none focus:ring-0 " readonly>

                                <!-- Guests -->
                                <div x-data="{
                                                        open: false,
                                                        adultCount: 0,
                                                        childCount: 0,
                                                        infantCount: 0,
                                                        guestText: 'Add guests',

                                                        toggle() {
                                                            this.open ? this.close() : (this.$refs.button.focus(), this.open = true)
                                                        },

                                                        close(focusAfter) {
                                                            if (!this.open) return
                                                            this.open = false
                                                            focusAfter && focusAfter.focus()
                                                        },

                                                        applyGuest() {
                                                            let total = this.adultCount + this.childCount + this.infantCount

                                                            if (total === 0) {
                                                                this.guestText = 'Add guests'
                                                            } else {
                                                                this.guestText = `${total} Guest${total > 1 ? 's' : ''}`
                                                            }

                                                            this.close(this.$refs.button)
                                                        }
                                                    }" x-on:keydown.escape.prevent.stop="close($refs.button)"
                                    x-on:focusin.window="! $refs.panel.contains($event.target) && close()"
                                    x-id="['dropdown-button']" class="relative">
                                    <!-- Button -->
                                    <button x-ref="button" x-on:click="toggle()" :aria-expanded="open"
                                        :aria-controls="$id('dropdown-button')" type="button"
                                        class="relative flex items-center whitespace-nowrap justify-center gap-2 py-2 rounded-lg  px-4">
                                        <span x-text="guestText" class="text-gray-500"></span>
                                    </button>

                                    <!-- Panel -->
                                    <div x-ref="panel" x-show="open" x-transition.origin.top.left
                                        x-on:click.outside="close($refs.button)" :id="$id('dropdown-button')" x-cloak
                                        class="absolute -left-48 w-96 rounded-lg shadow-sm mt-2 z-10 origin-top-left bg-white p-6 outline-none border border-gray-200 space-y-8">
                                        <p class="text-gray-500 text-sm ">You can select up to 12 travelers in total.
                                        </p>
                                        <!-- Adult -->
                                        <div class="flex justify-between">
                                            <div class="gap-2">
                                                <h class="text-base">Adult</h>
                                                <p class="text-sm text-gray-500">13+</p>
                                            </div>
                                            <div class="flex items-center">
                                                <div class="grid grid-cols-3 w-full gap-3">
                                                    <button :disabled="adultCount <=0" @click="adultCount--"
                                                        class="disabled:text-gray-400">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                            class="size-6">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                        </svg>
                                                    </button>
                                                    <span x-text="adultCount"></span>
                                                    <button @click="adultCount++">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                            class="size-6">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                        </svg>
                                                    </button>

                                                </div>
                                            </div>
                                        </div>
                                        <!-- child -->
                                        <div class="flex justify-between">
                                            <div class="gap-2">
                                                <h class="text-base">Children</h>
                                                <p class="text-sm text-gray-500">3-12</p>
                                            </div>
                                            <div class="flex items-center">
                                                <div class="grid grid-cols-3 w-full gap-3">
                                                    <button :disabled="childCount <=0" @click="childCount--"
                                                        class="disabled:text-gray-400">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                            class="size-6">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                        </svg>
                                                    </button>
                                                    <div x-text="childCount"></div>
                                                    <button @click="childCount++">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                            class="size-6">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                        </svg>
                                                    </button>

                                                </div>
                                            </div>
                                        </div>
                                        <!-- infant -->
                                        <div class="flex justify-between">
                                            <div class="gap-2">
                                                <h class="text-base">Infant</h>
                                                <p class="text-sm text-gray-500">0-2</p>
                                            </div>
                                            <div class="flex items-center">
                                                <div class="grid grid-cols-3 w-full gap-3">
                                                    <button :disabled="infantCount <=0" @click="infantCount--"
                                                        class="disabled:text-gray-400">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                            class="size-6">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                        </svg>
                                                    </button>
                                                    <div x-text="infantCount"></div>
                                                    <button @click="infantCount++">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                            class="size-6">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                        </svg>
                                                    </button>

                                                </div>
                                            </div>
                                        </div>
                                        <button @click="applyGuest()"
                                            class="flex px-4 py-2 rounded-full bg-red-800 hover:bg-red-900 shadow-sm text-base text-white justify-self-end">Apply</button>
                                    </div>
                                </div>

                            </div>


                            <button class="w-full bg-red-500 text-white py-3 rounded-full hover:bg-red-600 mb-3">
                                Check availability
                            </button>

                            <div x-data="{open:false}"
                              x-effect="document.body.classList.toggle('overflow-hidden', open)"
                              >
                                <button @click="open=true"
                                    class="w-full text-black hover:text-white py-3 border shadow-sm rounded-full hover:bg-red-500 mb-3 transition-transform ">Make
                                    enquiry</button>
                                <div x-show="open" id="modalOverlay" x-cloak
                                    class=" fixed flex justify-center items-center backdrop-blur-sm inset-0 bg-black/30 ">
                                    <!-- modal Box -->
                                    <div @click.outside="open = false" x-transition 
                                        class="bg-white p-6 md:p-8 rounded-lg shadow-lg max-w-[750px] w-full ">
                                        <!-- header -->
                                        <div class="flex justify-between items-start mb-6">
                                            <div>
                                                <h2 class="text-2xl font-semibold">Make enquiry</h2>
                                                <p class="text-gray-500 mt-1">
                                                    Have a question before booking? Message us to learn more.
                                                </p>
                                            </div>

                                            <!-- Close Button -->
                                            <button @click="open = false" class="text-gray-500 hover:text-black text-xl">
                                                ✕
                                            </button>
                                        </div>
                                        <!-- form -->
                                        <form class="space-y-4">

                                            <!-- Name Row -->
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <input type="text" placeholder="First name *"
                                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500">

                                                <input type="text" placeholder="Last name *"
                                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500">
                                            </div>

                                            <!-- Email -->
                                            <input type="email" placeholder="Email *"
                                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500">

                                            <!-- Phone -->
                                            <input type="text" placeholder="Phone *"
                                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500">

                                            <!-- Message -->
                                            <textarea rows="5" placeholder="Your question *"
                                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500"></textarea>

                                            <!-- Submit Button -->
                                            <button type="submit"
                                                class="w-full bg-orange-500 hover:bg-orange-600 text-white font-medium py-3 rounded-full text-lg transition">
                                                Send enquiry
                                            </button>

                                        </form>
                                    </div>
                                </div>


                            </div>
                            <div class="bg-white rounded-xl shadow-md p-6 mt-4">
                                <h1 class="font-bold text-lg py-4">Why booking with Doha Tours & Holidays?</h1>
                                <ul class="text-base text-gray-600">
                                    <li class="flex gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="size-6 text-green-500">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                        </svg>
                                        Free cancellation up to 24 hours
                                    </li>
                                    <li class="flex gap-2"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                            class="size-6 text-green-500">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                        </svg>Trusted by 100k+ travelers</li>
                                    <li class="flex gap-2"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                            class="size-6 text-green-500">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                        </svg>Get the lowest prices</li>
                                    <li class="flex gap-2"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                            class="size-6 text-green-500">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                        </svg>24-hours support</li>
                                </ul>
                            </div>

                        </div>
                    </div>

                </div>



                {{-- RELATED TOURS --}}
                <h2 class="text-2xl font-semibold mt-16 mb-6">
                    You might also like…
                </h2>

                <div class="grid md:grid-cols-3 gap-6">

                    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                        <img src="/images/topRatedTrips/zekreet-3.jpg" class="h-52 w-full object-cover">
                        <div class="p-4">
                            <h3 class="font-medium">Qatar North & West Discovery</h3>
                            <p class="text-red-500 font-bold">from 90$</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                        <img src="/images/topRatedTrips/DST3.jpg" class="h-52 w-full object-cover">
                        <div class="p-4">
                            <h3 class="font-medium">West Qatar Adventure</h3>
                            <p class="text-red-500 font-bold">from 90$</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                        <img src="/images/topRatedTrips/trip1.webp" class="h-52 w-full object-cover">
                        <div class="p-4">
                            <h3 class="font-medium">Northern Qatar Tour</h3>
                            <p class="text-red-500 font-bold">from 70$</p>
                        </div>
                    </div>

                </div>


            </div>



            {{-- IMAGE MODAL --}}
            <div x-show="show" x-cloak x-transition class="fixed inset-0 bg-black/90 z-50 flex items-center justify-center">

                <div class="relative w-[90%] max-w-6xl">

                    <button @click="close()" class="absolute top-5 right-6 text-white text-4xl">
                        ✕
                    </button>
                    <img :src="images[current]" class="max-h-[85vh] mx-auto rounded-lg object-contain">
                    <button @click="prev()" class="absolute left-6 top-1/2 -translate-y-1/2 text-white text-4xl">
                        ❮
                    </button>

                    <button @click="next()" class="absolute right-6 top-1/2 -translate-y-1/2 text-white text-4xl">
                        ❯
                    </button>

                    <div class="absolute bottom-6 right-8 text-white">
                        <span x-text="current+1"></span> /
                        <span x-text="images.length"></span>
                    </div>

                </div>

            </div>

        </div>



        <script>

            function gallery() {

                return {

                    show: false,

                    current: 0,

                    images: [
                        '/images/topRatedTrips/trip1.webp',
                        '/images/topRatedTrips/Doha-Skyline.webp',
                        '/images/topRatedTrips/DST3.jpg',
                        '/images/topRatedTrips/zekreet-3.jpg',
                        '/images/topRatedTrips/trip1.webp'
                    ],

                    open(index) {
                        this.current = index
                        this.show = true
                    },

                    close() {
                        this.show = false
                    },

                    next() {
                        this.current = (this.current + 1) % this.images.length
                    },

                    prev() {
                        this.current = (this.current - 1 + this.images.length) % this.images.length
                    }

                }

            }

        </script>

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


</x-front-layout>