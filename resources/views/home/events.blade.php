@php
$testimonials = [
    [
        'text' => 'Doha Tours made our Qatar trip absolutely seamless. From the desert safari to the city tour, everything was perfectly organized and personalized. The team went above and beyond to ensure we felt comfortable and cared for throughout. I’ll definitely book with them again!',
        'name' => 'Emma Rodriguez',
        'country' => 'From Spain',
        'rating' => 5,
    ],
    [
        'text' => 'Excellent service and very professional staff. The vehicles were clean and on time. Our entire group enjoyed the experience and the support provided during the trip.',
        'name' => 'David Miller',
        'country' => 'From USA',
        'rating' => 5,
    ],
    [
        'text' => 'The team handled everything smoothly and made our business event transportation stress-free. Highly recommended for corporate transfers.',
        'name' => 'Sophia Laurent',
        'country' => 'From France',
        'rating' => 5,
    ],
];
@endphp

<section
    class="py-12"
    x-data="{
        timer:null,

        init(){
            this.$nextTick(() => {
                const s = this.$refs.slider;
                s.scrollLeft = s.scrollWidth / 2;
                this.auto();
            });
        },

        slide(dir = 1){
            const s = this.$refs.slider;
            const card = s.children[0];
            const gap  = parseFloat(getComputedStyle(s).columnGap) || 0;
            const w = card.offsetWidth + gap;

            s.scrollBy({ left: dir * w, behavior:'smooth' });
            this.wrap();
        },

       wrap(){
    const s = this.$refs.slider;
    const half = s.scrollWidth / 2;

    setTimeout(() => {

        // temporarily disable smooth scrolling
        s.style.scrollBehavior = 'auto';

        if(s.scrollLeft >= half){
            s.scrollLeft -= half;
        }

        if(s.scrollLeft <= 0){
            s.scrollLeft += half;
        }

        // re-enable smooth scrolling
        requestAnimationFrame(() => {
            s.style.scrollBehavior = 'smooth';
        });

    }, 350);
},

        auto(){
            this.timer = setInterval(() => this.slide(1), 3500);
        },

        stop(){
            clearInterval(this.timer);
        }
    }"
>

    <div class="max-w-6xl mx-auto px-4">

        <!-- Top heading -->
        <h2 class="text-3xl font-bold text-center ">
            Events
        </h2>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

            <!-- Left content -->
            <div>
                <p class="uppercase tracking-widest text-base mb-4">
                    Testimonial
                </p>

                <h3 class="text-4xl font-bold leading-tight">
                    The Voice of Our Happy Customers?
                </h3>
            </div>

            <!-- Right slider -->
            <div class="relative">

                <!-- arrows -->
                <!-- <div class="absolute -top-14 right-0 flex gap-3">
                    <button
                        @click="slide(-1)"
                        class="w-10 h-10 rounded-full border flex items-center justify-center"
                    >‹</button>

                    <button
                        @click="slide(1)"
                        class="w-10 h-10 rounded-full border flex items-center justify-center"
                    >›</button>
                </div> -->

                <div
                    x-ref="slider"
                    @mouseenter="stop()"
                    @mouseleave="auto()"
                    class="
                        grid grid-flow-col
                        auto-cols-[100%]
                        gap-8
                        overflow-x-auto
                        no-scrollbar
                        scroll-smooth
                    "
                >

                    <!-- first loop -->
                    @foreach($testimonials as $item)
                        <div class="text-center px-4">
                            <div class="flex justify-center mb-6">
                                @for($i=0;$i<$item['rating'];$i++)
                                    <span class="text-red-700 text-3xl">★</span>
                                @endfor
                            </div>

                            <p class="text-gray-500 text-2xl leading-tight mb-8">
                                {{ $item['text'] }}
                            </p>

                            <h4 class="font-semibold text-lg">
                                {{ $item['name'] }}
                            </h4>

                            <p class="text-gray-500 text-sm">
                                {{ $item['country'] }}
                            </p>
                        </div>
                    @endforeach

                    <!-- duplicate loop for infinite effect -->
                    @foreach($testimonials as $item)
                        <div class="text-center px-4">
                            <div class="flex justify-center mb-6">
                                @for($i=0;$i<$item['rating'];$i++)
                                    <span class="text-red-700 text-3xl">★</span>
                                @endfor
                            </div>

                            <p class="text-gray-500 text-2xl leading-tight mb-8">
                                {{ $item['text'] }}
                            </p>

                            <h4 class="font-semibold text-lg">
                                {{ $item['name'] }}
                            </h4>

                            <p class="text-gray-500 text-sm">
                                {{ $item['country'] }}
                            </p>
                        </div>
                    @endforeach

                </div>

            </div>

        </div>

    </div>

</section>