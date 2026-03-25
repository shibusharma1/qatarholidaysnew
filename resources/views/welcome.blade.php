<x-front-layout>

  <section id="hero" class="hero relative">
        @include('layouts.partials.header')
        <div class=" relative hero-left flex items-center px-6 md:px-12 lg:px-20 py-24 lg:py-0 ">
            <img src="{{url('images/hero-left.jpg') }}" alt="hero left"
                class="absolute inset-0 z-10 w-max h-full object-cover">
            <div class="max-w-xl pt-0 z-20 relative  left-20" data-aos="fade-right" data-aos-duration="1000">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold font-dm leading-tight">
                    Desert. Culture.<br>Luxury.
                </h1>
                <p class="text-gray-600 text-lg md:text-xl mt-5" data-aos="fade-right" data-aos-delay="200"
                    data-aos-duration="1500">See Doha Like Never Before.</p>
                <div class="flex flex-wrap items-center gap-4 mt-8">
                    <a href="#"
                        class="bg-red-800 text-white px-7 py-3 rounded-full w-full sm:w-auto text-center hover:bg-red-900 transition"
                        data-aos="fade-right" data-aos-delay="400" data-aos-duration="1500">View
                        all Tours</a>
                    <a href="tel:+97474740441"
                        class="border border-gray-800 px-6 py-3 rounded-full flex items-center justify-center gap-2 hover:bg-red-800 hover:text-white transition w-full sm:w-auto"
                        data-aos="fade-right" data-aos-delay="800" data-aos-duration="1000">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                        </svg>
                        +974 7474 0441
                    </a>
                </div>
            </div>
        </div>

        <div class="hero-right">
            <div class="w-full lg:w-[416px] h-full lg:h-screen relative">
                <img src="{{ asset('images/camel.png') }}" alt="camel"
                    class="z-30 absolute right-10 lg:right-24 top-24 lg:top-[155px] w-32 lg:w-auto" data-aos="fade-left"
                    data-aos-delay="400" data-aos-duration="1500">
            </div>
        </div>
    </section>

    @include('home.about')
    @include('home.TopRatedTrips')
    @include('home.popularActivities')
    @include('home.transfers')
    @include('home.events')
    @include('home.faq')

</x-front-layout>