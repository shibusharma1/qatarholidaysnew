@php
$transfers = [
    [
        'title' => 'Airport & Hotel Transfers',
        'desc'  => 'Enjoy a smooth arrival or departure with our...',
        'image' => asset('images/transfers/airport and hotel.png'),
        'rating' => 0,
    ],
    [
        'title' => 'Port & Cruise Terminal Transfers',
        'desc'  => 'Smooth arrival and departure services for cruise passengers...',
        'image' => asset('images/transfers/ship.jpg'),
        'rating' => 0,
    ],
    [
        'title' => 'Event Transfers',
        'desc'  => 'Dedicated transport for corporate events, conferences, sports events,...',
        'image' => asset('images/transfers/event.jpg'),
        'rating' => 0,
    ],
    [
        'title' => 'Group Transfers',
        'desc'  => 'Mini vans, mini buses and luxury coaches for...',
        'image' => asset('images/transfers/group.webp'),
        'rating' => 0,
    ],
    [
        'title' => 'Luxury Transfers',
        'desc'  => 'Premium vehicles and professional chauffeurs...',
        'image' => asset('images/transfers/luxury.jpg'),
        'rating' => 0,
    ],
    [
        'title' => 'City Transfers',
        'desc'  => 'Reliable city to city and local transfers...',
        'image' => asset('images/transfers/city customized.jpg'),
        'rating' => 0,
    ],
];
@endphp

<style>
.no-scrollbar::-webkit-scrollbar{display:none;}
.no-scrollbar{-ms-overflow-style:none;scrollbar-width:none;}
[x-cloak] {
    display: none !important;
}
</style>

<section
    class="py-12 bg-gray-100"
    x-data="{
        open:false,
        timer:null,

        init(){
            this.$nextTick(() => {
                const s = this.$refs.slider;
                s.scrollLeft = s.scrollWidth / 2;
                this.auto();
            });
        },

        cardWidth(){
            const s = this.$refs.slider;
            const card = s.children[0];
            const gap  = parseFloat(getComputedStyle(s).columnGap) || 0;
            return card.offsetWidth + gap;
        },

        slide(dir = 1){
            const s = this.$refs.slider;
            s.scrollBy({
                left: dir * this.cardWidth(),
                behavior: 'smooth'
            });

            this.wrap();
        },

        wrap(){
            const s = this.$refs.slider;
            const half = s.scrollWidth / 2;

            setTimeout(() => {
                if (s.scrollLeft >= half * 1.01) {
                    s.scrollLeft -= half;
                }

                if (s.scrollLeft <= 0) {
                    s.scrollLeft += half;
                }
            }, 350);
        },

        auto(){
            this.timer = setInterval(() => {
                this.slide(1);
            }, 3000);
        },

        stop(){
            clearInterval(this.timer);
        }
    }"
>

    <div class="max-w-7xl mx-auto px-4">

        <!-- header -->
        <div class="flex items-center justify-between mb-10">

            <h2 class="text-3xl font-bold" data-aos="fade-up">
                Transfers
            </h2>

            <div class="flex items-center gap-4">

                <button
                    @click="open = true"
                    class="text-orange-500 underline underline-offset-4 font-medium"
                >
                    View all Transfers
                </button>

                <div class="hidden md:flex gap-2">

                    <button
                        @click="slide(-1)"
                        class="w-10 h-10 rounded-full border flex items-center justify-center bg-white "
                    >
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </button>

                    <button
                        @click="slide(1)"
                        class="w-10 h-10 rounded-full border flex items-center justify-center bg-white "
                    >
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>

                </div>

            </div>

        </div>


        <!-- GRID SLIDER -->
        <div
    x-ref="slider"
    @mouseenter="stop()"
    @mouseleave="auto()"
    class="
        grid grid-flow-col
        auto-cols-[100%]
        sm:auto-cols-[50%]
        md:auto-cols-[33.3333%]
        lg:auto-cols-[25%]
        gap-8
        overflow-x-auto
        scroll-smooth
        no-scrollbar
    "
>

            {{-- first set --}}
            @foreach($transfers as $item)
                <div
                    class="bg-white rounded-3xl border overflow-hidden group"
                    data-aos="fade-up"
                >

                    <div class="relative h-[300px] overflow-hidden">

                        <img
                            src="{{ $item['image'] }}"
                            alt="{{ $item['title'] }}"
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                        >

                        <button
                            class="absolute top-3 right-3 w-9 h-9 bg-white rounded-full flex items-center justify-center shadow"
                        >
                            ♡
                        </button>

                    </div>

                    <div class="p-5">

                        <h3 class="font-semibold text-lg mb-2">
                            {{ $item['title'] }}
                        </h3>

                        <p class="text-gray-500 text-sm mb-6">
                            {{ $item['desc'] }}
                        </p>

                        <div class="flex items-center gap-2 text-sm">
                            <span class="text-red-700">★</span>
                            <span>{{ $item['rating'] }} (0)</span>
                            <span class="mx-1 text-gray-300">|</span>
                            <span>from</span>
                        </div>

                    </div>

                </div>
            @endforeach

            {{-- duplicate set (for infinite loop) --}}
            @foreach($transfers as $item)
                <div
                    class="bg-white rounded-3xl border overflow-hidden group"
                    data-aos="fade-up"
                >

                    <div class="relative h-[300px] overflow-hidden">

                        <img
                            src="{{ $item['image'] }}"
                            alt="{{ $item['title'] }}"
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                        >

                        <button
                            class="absolute top-3 right-3 w-9 h-9 bg-white rounded-full flex items-center justify-center shadow"
                        >
                            ♡
                        </button>

                    </div>

                    <div class="p-5">

                        <h3 class="font-semibold text-lg mb-2">
                            {{ $item['title'] }}
                        </h3>

                        <p class="text-gray-500 text-sm mb-6">
                            {{ $item['desc'] }}
                        </p>

                        <div class="flex items-center gap-2 text-sm">
                            <span class="text-red-700">★</span>
                            <span>{{ $item['rating'] }} (0)</span>
                            <span class="mx-1 text-gray-300">|</span>
                            <span>from</span>
                        </div>

                    </div>

                </div>
            @endforeach

        </div>

    </div>


    <!-- ================= MODAL ================= -->

    <div
        x-show="open"
        x-transition
        x-cloak
        class="fixed inset-0 z-50 bg-black/50 flex items-center justify-center px-4"
    >

        <div
            @click.outside="open=false"
            class="bg-white w-full max-w-7xl rounded-3xl p-8 overflow-y-auto max-h-[90vh]"
        >

            <div class="flex justify-between items-center mb-8">

                <h3 class="text-2xl font-bold">
                    All Transfers
                </h3>

                <button
                    @click="open=false"
                    class="text-2xl text-gray-500 hover:text-black"
                >
                    &times;
                </button>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">

                @foreach($transfers as $item)

                    <div
                        class="bg-white rounded-3xl border overflow-hidden group"
                        data-aos="fade-up"
                    >

                        <div class="relative h-[210px] overflow-hidden">

                            <img
                                src="{{ $item['image'] }}"
                                alt="{{ $item['title'] }}"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                            >

                            <button
                                class="absolute top-3 right-3 w-9 h-9 bg-white rounded-full flex items-center justify-center shadow"
                            >
                                ♡
                            </button>

                        </div>

                        <div class="p-5">

                            <h4 class="font-semibold text-lg mb-2">
                                {{ $item['title'] }}
                            </h4>

                            <p class="text-gray-500 text-sm mb-6">
                                {{ $item['desc'] }}
                            </p>

                            <div class="flex items-center gap-2 text-sm">
                                <span class="text-red-700">★</span>
                                <span>{{ $item['rating'] }} (0)</span>
                                <span class="mx-1 text-gray-300">|</span>
                                <span>from</span>
                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        </div>

    </div>

</section>
