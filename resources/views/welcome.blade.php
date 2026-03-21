<x-front-layout>

    <section id="hero" class="hero relative">
        <div class="hero-left flex items-center px-6 md:px-12 lg:px-20 py-24">
            
            <img src="{{ url('images/hero-left.jpg') }}" 
                 class="absolute inset-0 z-10 w-full h-full object-cover">

            <div class="max-w-xl z-20 relative left-20">
                <h1 class="text-5xl font-bold">
                    Desert. Culture.<br>Luxury.
                </h1>

                <p class="text-gray-600 text-lg mt-5">
                    See Doha Like Never Before.
                </p>

                <div class="flex gap-4 mt-8">
                    <a href="#" class="bg-red-600 text-white px-7 py-3 rounded-full">
                        View Tours
                    </a>
                </div>
            </div>
        </div>

        <div class="hero-right"></div>
    </section>

    @include('home.about')
    @include('home.TopRatedTrips')
    @include('home.popularActivities')
    @include('home.transfers')
    @include('home.events')
    @include('home.faq')

</x-front-layout>