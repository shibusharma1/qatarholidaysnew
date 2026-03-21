
@php
$activities = [
    [
        'title' => 'Al Zubara Fort',
        'image' => asset('images/popularActivities/Zubara-Fort-1-600x450.jpg')
    ],
    [
        'title' => 'Camel Riding',
        'image' => asset('images/popularActivities/camel Riding.jpg')
    ],
    [
        'title' => 'Falcon Hunting',
        'image' => asset('images/popularActivities/falconHunting.jpg')
    ],
    [
        'title' => 'Doha Fort',
        'image' => asset('images/popularActivities/dohaFort.webp')
    ],
    [
        'title' => 'Angry Bird World Theme Park',
        'image' => asset('images/popularActivities/AngryBirdThemePark.jpg')
    ],
    [
        'title' => 'Museum of Qatar',
        'image' => asset('images/popularActivities/museum.jpg')
    ],
    [
        'title' => 'Desert Safari',
        'image' => asset('images/popularActivities/camel Riding.jpg')
    ],
   
];
@endphp


<section
    class="py-12"
    x-data="{ open:false }"
>
    <div class="max-w-full mx-auto px-16">

        <!-- heading -->
        <h2 class="text-3xl font-bold mb-8" data-aos="fade-up">
            Popular Activities
        </h2>

        <!-- cards grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            @foreach(collect($activities)->take(6) as $activity)

                <div
                    class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden group"
                    data-aos="fade-up"
                >
                    <div class="flex h-[200px]">

                        <!-- image side -->
                        <div class="w-[50%] relative overflow-hidden">

                            <img
                                src="{{ $activity['image'] }}"
                                alt="{{ $activity['title'] }}"
                                class="activityCard w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                               
                            >

                        </div>

                        <!-- content side -->
                        <div class="flex-1 flex items-center px-6">
                            <h3 class="text-lg font-semibold">
                                {{ $activity['title'] }}
                            </h3>
                        </div>

                    </div>
                </div>

            @endforeach

        </div>

        <!-- view more button -->
        <div class="text-center mt-14">
            <button
                @click="open = true"
                class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-3 rounded-full transition"
            >
                view more
            </button>
        </div>

    </div>


    <!-- ================= MODAL ================= -->

    <div
        x-show="open"
        x-transition
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4"
    >

        <!-- modal box -->
        <div
            @click.outside="open=false"
            class="bg-white w-full max-w-7xl rounded-3xl p-8 overflow-y-auto max-h-[90vh]"
        >

            <!-- modal header -->
            <div class="flex justify-between items-center mb-8">
                <h3 class="text-2xl font-bold">
                    All Popular Activities
                </h3>

                <button
                    @click="open=false"
                    class="text-gray-500 hover:text-black text-2xl"
                >
                    &times;
                </button>
            </div>

            <!-- modal grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

                @foreach($activities as $activity)

                    <div
                        class="bg-white rounded-3xl shadow-sm overflow-hidden group"
                        data-aos="fade-up"
                    >

                        <div class="flex h-[200px]">

                            <div class="w-[50%] relative overflow-hidden">

                                <img
                                    src="{{ $activity['image'] }}"
                                    alt="{{ $activity['title'] }}"
                                    class="activityCard w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                  
                                >

                            </div>

                            <div class="flex-1 flex items-center px-6">
                                <h4 class="text-lg font-semibold">
                                    {{ $activity['title'] }}
                                </h4>
                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        </div>

    </div>

</section>