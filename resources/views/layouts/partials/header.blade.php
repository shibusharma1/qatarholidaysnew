<header x-data="{ last: 0, hidden: false }" x-init="
window.addEventListener('scroll', () => {
const current = window.pageYOffset || document.documentElement.scrollTop;
hidden = current > last;
last = current <= 0 ? 0 : current;
});
" :class="hidden ? '-translate-y-full' : 'translate-y-0'"
    class="absolute top-0 left-0 w-full z-50 flex bg-transparent transition-transform duration-300">

    <nav class="mx-auto px-4 lg:px-12 w-full py-1 flex items-center justify-between">
        

        <div class="flex gap-6">
            <!-- logo -->
            <a href="{{ route('home') }}">
                <img src="{{ asset('images/logo.png') }}" class="h-12 lg:h-[122px]">
            </a>
            <!-- Nav links -->
            <ul class="flex items-center space-x-7 text-base font-medium  text-black">

                <li>
                    <a href="{{ route('home') }}" class="hover:text-[#FF4B26] transition ">Home</a>
                </li>

                <!-- TOURS -->

                <li x-data="{open:false}" @mouseenter="open=true" @mouseleave="open=false"
                    class="relative flex items-center cursor-pointer">

                    <a  class="hover:text-[#FF4B26] transition ">Tours</a>

                    <svg class="w-3 h-3 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                    </svg>

                    <div x-show="open" @mouseenter="open=true" @mouseleave="open=false" x-transition
                        class="absolute top-full left-0  w-56 bg-white shadow-xl rounded-xl p-5 space-y-3 normal-case"
                        style="display:none">

                        <a href="{{ route('tours.index') }}" class="block text-black hover:text-[#FF4B26]">Private Tour</a>
                        <a href="#" class="block text-black hover:text-[#FF4B26]">Group Tour</a>
                        <a href="#" class="block text-black hover:text-[#FF4B26]">Multi-Day Tour</a>
                        <a href="#" class="block text-black hover:text-[#FF4B26]">Sharing Tour</a>

                    </div>
                </li>


                <!-- SERVICES -->

                <li x-data="{open:false}" @mouseenter="open=true" @mouseleave="open=false"
                    class="relative flex items-center cursor-pointer">

                    <span class="hover:text-[#FF4B26] transition ">Services</span>

                    <svg class="w-3 h-3 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                    </svg>

                    <div x-show="open" x-transition
                        class="absolute top-full left-0  w-64 bg-white shadow-xl rounded-xl p-5 space-y-3 normal-case"
                        style="display:none">

                        <a href="#" class="block text-black hover:text-[#FF4B26]">Amusement Parks</a>
                        <a href="#" class="block text-black hover:text-[#FF4B26]">Historical Attractions</a>
                        <a href="#" class="block text-black hover:text-[#FF4B26]">Cultural Attraction</a>
                        <a href="#" class="block text-black hover:text-[#FF4B26]">Museum</a>
                        <a href="#" class="block text-black hover:text-[#FF4B26]">Shopping Malls</a>

                    </div>
                </li>


                <!-- ACTIVITIES MEGA MENU -->

                <li x-data="{open:false, active:'top', hoveredCategory: null, hoveredItem: null}"
                    @mouseenter="open=true" @mouseleave="open=false; hoveredCategory=null; hoveredItem=null"
                    class="relative flex items-center cursor-pointer">

                    <a href="{{ route('activities.index') }}" class="hover:text-[#FF4B26] transition ">
                        Activities
                    </a>

                    <!-- MEGA MENU WRAPPER -->
                    <div class="absolute left-1/2 -translate-x-1/3 top-full pt-6">

                        <div x-show="open" x-transition
                            class="w-[950px] h-80 bg-white shadow-2xl rounded-2xl p-10 grid grid-cols-4 gap-10"
                            style="display:none">

                            <!-- LEFT CATEGORY MENU -->
                            <div class="space-y-4 border-r pr-6">
                                <a @mouseenter="active='top'; hoveredCategory='top'" class="block cursor-pointer"
                                    :class="{
                                       'text-[#FF4B26]': hoveredCategory === 'top' || (hoveredCategory === null && active === 'top'),
                                       'text-black': hoveredCategory !== 'top' && !(hoveredCategory === null && active === 'top')
                                   }">
                                    Top Destinations
                                </a>

                                <a @mouseenter="active='amusement'; hoveredCategory='amusement'"
                                    class="block cursor-pointer" :class="{
                                       'text-[#FF4B26]': hoveredCategory === 'amusement' || (hoveredCategory === null && active === 'amusement'),
                                       'text-black': hoveredCategory !== 'amusement' && !(hoveredCategory === null && active === 'amusement')
                                   }">
                                    Amusement Park
                                </a>

                                <a @mouseenter="active='historical'; hoveredCategory='historical'"
                                    class="block cursor-pointer" :class="{
                                       'text-[#FF4B26]': hoveredCategory === 'historical' || (hoveredCategory === null && active === 'historical'),
                                       'text-black': hoveredCategory !== 'historical' && !(hoveredCategory === null && active === 'historical')
                                   }">
                                    Historical and traditional Experiences
                                </a>

                                <a @mouseenter="active='museum'; hoveredCategory='museum'" class="block cursor-pointer"
                                    :class="{
                                       'text-[#FF4B26]': hoveredCategory === 'museum' || (hoveredCategory === null && active === 'museum'),
                                       'text-black': hoveredCategory !== 'museum' && !(hoveredCategory === null && active === 'museum')
                                   }">
                                    Museums of Qatar
                                </a>
                            </div>


                            <!-- RIGHT CONTENT AREA -->
                            <div class="col-span-2">

                                <!-- TOP DESTINATIONS -->
                                <div x-show="active==='top'" data-aos="fade-up">
                                    <p class="font-semibold mb-4 text-gray-500">TOP DESTINATIONS</p>
                                    <div class="grid grid-cols-2 gap-4">
                                        <a @mouseenter="hoveredItem='khor'" @mouseleave="hoveredItem=null"
                                            class="cursor-pointer" :class="{
                                               'text-[#FF4B26]': hoveredItem === 'khor',
                                               'text-black': hoveredItem !== 'khor'
                                           }">Al Khor Park and Zoo</a>
                                        <a @mouseenter="hoveredItem='AngryBird'" @mouseleave="hoveredItem=null"
                                            class="cursor-pointer" :class="{
                                               'text-[#FF4B26]': hoveredItem === 'AngryBird',
                                               'text-black': hoveredItem !== 'AngryBird'
                                           }">Angry Bird World Theme Park</a>
                                        <a @mouseenter="hoveredItem='quest'" @mouseleave="hoveredItem=null"
                                            class="cursor-pointer" :class="{
                                               'text-[#FF4B26]': hoveredItem === 'quest',
                                               'text-black': hoveredItem !== 'quest'
                                           }">Doha Quest</a>
                                        <a @mouseenter="hoveredItem='Rock'" @mouseleave="hoveredItem=null"
                                            class="cursor-pointer" :class="{
                                               'text-[#FF4B26]': hoveredItem === 'Rock',
                                               'text-black': hoveredItem !== 'Rock'
                                           }">AI Jassasiya Rock Art site</a>
                                        <a @mouseenter="hoveredItem='bazan'" @mouseleave="hoveredItem=null"
                                            class="cursor-pointer" :class="{
                                               'text-[#FF4B26]': hoveredItem === 'bazan',
                                               'text-black': hoveredItem !== 'bazan'
                                           }">Bazan Towers</a>
                                        <a @mouseenter="hoveredItem='ArabMuseum'" @mouseleave="hoveredItem=null"
                                            class="cursor-pointer" :class="{
                                               'text-[#FF4B26]': hoveredItem === 'ArabMuseum',
                                               'text-black': hoveredItem !== 'ArabMuseum'
                                           }">Mathaf: Arab Museum of Modern Art</a>
                                        <a @mouseenter="hoveredItem='msheireb'" @mouseleave="hoveredItem=null"
                                            class="cursor-pointer" :class="{
                                               'text-[#FF4B26]': hoveredItem === 'msheireb',
                                               'text-black': hoveredItem !== 'msheireb'
                                           }">Msheireb Museum</a>
                                        <a @mouseenter="hoveredItem='Sheik'" @mouseleave="hoveredItem=null"
                                            class="cursor-pointer" :class="{
                                               'text-[#FF4B26]': hoveredItem === 'Sheik',
                                               'text-black': hoveredItem !== 'Sheik'
                                           }">Sheik Faisal Bin Qassim AI Thani Museum</a>
                                    </div>
                                </div>


                                <!-- AMUSEMENT PARKS -->
                                <div x-show="active==='amusement'" data-aos="fade-up">
                                    <p class="font-semibold mb-4 text-gray-500">TOP DESTINATIONS IN AMUSEMENT PARKS</p>
                                    <div class="grid grid-cols-2 gap-4">
                                        <a @mouseenter="hoveredItem='AI Khor Park and Zoo'"
                                            @mouseleave="hoveredItem=null" class="cursor-pointer" :class="{
                                               'text-[#FF4B26]': hoveredItem === 'AI Khor Park and Zoo',
                                               'text-black': hoveredItem !== 'AI Khor Park and Zoo'
                                           }">AI Khor Park and Zoo</a>
                                        <a @mouseenter="hoveredItem='angryBirds'" @mouseleave="hoveredItem=null"
                                            class="cursor-pointer" :class="{
                                               'text-[#FF4B26]': hoveredItem === 'angryBirds',
                                               'text-black': hoveredItem !== 'angryBirds'
                                           }">Angry Bird World Theme Park</a>
                                        <a @mouseenter="hoveredItem='Desert Falls Water and Adventure Park'"
                                            @mouseleave="hoveredItem=null" class="cursor-pointer" :class="{
                                               'text-[#FF4B26]': hoveredItem === 'Desert Falls Water and Adventure Park',
                                               'text-black': hoveredItem !== 'Desert Falls Water and Adventure Park'
                                           }">Desert Falls Water and Adventure Park</a>
                                        <a @mouseenter="hoveredItem='Doha Quest'" @mouseleave="hoveredItem=null"
                                            class="cursor-pointer" :class="{
                                               'text-[#FF4B26]': hoveredItem === 'Doha Quest',
                                               'text-black': hoveredItem !== 'Doha Quest'
                                           }">Doha Quest</a>
                                        <a @mouseenter="hoveredItem='Lusail Winter Wonderland'"
                                            @mouseleave="hoveredItem=null" class="cursor-pointer" :class="{
                                               'text-[#FF4B26]': hoveredItem === 'Lusail Winter Wonderland',
                                               'text-black': hoveredItem !== 'Lusail Winter Wonderland'
                                           }">Lusail Winter Wonderland</a>
                                        <a @mouseenter="hoveredItem='Meryal Water Park'" @mouseleave="hoveredItem=null"
                                            class="cursor-pointer" :class="{
                                               'text-[#FF4B26]': hoveredItem === 'Meryal Water Park',
                                               'text-black': hoveredItem !== 'Meryal Water Park'
                                           }">Meryal Water Park</a>
                                    </div>
                                </div>


                                <!-- HISTORICAL -->
                                <div x-show="active==='historical'" data-aos="fade-up">
                                    <p class="font-semibold mb-4 text-gray-500">TOP DESTINATION IN HISTORICAL AND
                                        TRADITIONAL EXPERIENCES </p>
                                    <div class="grid grid-cols-2 gap-4">
                                        <a @mouseenter="hoveredItem='AI Jassasiya Rock Art site'"
                                            @mouseleave="hoveredItem=null" class="cursor-pointer" :class="{
                                               'text-[#FF4B26]': hoveredItem === 'AI Jassasiya Rock Art site',
                                               'text-black': hoveredItem !== 'zubarah'
                                           }">AI Jassasiya Rock Art site</a>
                                        <a @mouseenter="hoveredItem='AI Khater House'" @mouseleave="hoveredItem=null"
                                            class="cursor-pointer" :class="{
                                               'text-[#FF4B26]': hoveredItem === 'AI Khater House',
                                               'text-black': hoveredItem !== 'AI Khater House'
                                           }">AI Khater House</a>
                                        <a @mouseenter="hoveredItem='AI Rekayat Fort'" @mouseleave="hoveredItem=null"
                                            class="cursor-pointer" :class="{
                                               'text-[#FF4B26]': hoveredItem === 'AI Rekayat Fort',
                                               'text-black': hoveredItem !== 'AI Rekayat Fort'
                                           }">AI Rekayat Fort</a>
                                        <a @mouseenter="hoveredItem='AI Wakrah Old Souq'" @mouseleave="hoveredItem=null"
                                            class="cursor-pointer" :class="{
                                               'text-[#FF4B26]': hoveredItem === 'AI Wakrah Old Souq',
                                               'text-black': hoveredItem !== 'AI Wakrah Old Souq'
                                           }">AI Wakrah Old Souq</a>
                                        <a @mouseenter="hoveredItem='AI Zubara Fort'" @mouseleave="hoveredItem=null"
                                            class="cursor-pointer" :class="{
                                               'text-[#FF4B26]': hoveredItem === 'AI Zubara Fort',
                                               'text-black': hoveredItem !== 'AI Zubara Fort'
                                           }">AI Zubara Fort</a>
                                        <a @mouseenter="hoveredItem='Bazan Towers'" @mouseleave="hoveredItem=null"
                                            class="cursor-pointer" :class="{
                                               'text-[#FF4B26]': hoveredItem === 'Bazan Towers',
                                               'text-black': hoveredItem !== 'Bazan Towers'
                                           }">Bazan Towers</a>
                                    </div>
                                </div>


                                <!-- MUSEUM -->
                                <div x-show="active==='museum'" data-aos="fade-up">
                                    <p class="font-semibold mb-4 text-gray-500">TOP DESTINATION IN MUSEUMS OF QATAR</p>
                                    <div class="grid grid-cols-2 gap-4">
                                        <a @mouseenter="3-2-1 Qatar Olympic and Sport Museum'"
                                            @mouseleave="hoveredItem=null" class="cursor-pointer" :class="{
                                               'text-[#FF4B26]': hoveredItem === '3-2-1 Qatar Olympic and Sport Museum',
                                               'text-black': hoveredItem !== '3-2-1 Qatar Olympic and Sport Museum'
                                           }">3-2-1 Qatar Olympic and Sport Museum</a>
                                        <a @mouseenter="hoveredItem='AI Thuraya Planetarium'"
                                            @mouseleave="hoveredItem=null" class="cursor-pointer" :class="{
                                               'text-[#FF4B26]': hoveredItem === 'AI Thuraya Planetarium',
                                               'text-black': hoveredItem !== 'AI Thuraya Planetarium'
                                           }">AI Thuraya Planetarium</a>
                                        <a @mouseenter="hoveredItem='Mathaf: Arab Museum of Modern Art'"
                                            @mouseleave="hoveredItem=null" class="cursor-pointer" :class="{
                                               'text-[#FF4B26]': hoveredItem === 'Mathaf: Arab Museum of Modern Art',
                                               'text-black': hoveredItem !== 'Mathaf: Arab Museum of Modern Art'
                                           }">Mathaf: Arab Museum of Modern Art</a>
                                        <a @mouseenter="hoveredItem='Museum of Illusions Doha'"
                                            @mouseleave="hoveredItem=null" class="cursor-pointer" :class="{
                                               'text-[#FF4B26]': hoveredItem === 'Museum of Illusions Doha',
                                               'text-black': hoveredItem !== 'Museum of Illusions Doha'
                                           }">Museum of Illusions Doha</a>
                                        <a @mouseenter="hoveredItem='National Museum of Qatar'"
                                            @mouseleave="hoveredItem=null" class="cursor-pointer" :class="{
                                               'text-[#FF4B26]': hoveredItem === 'National Museum of Qatar',
                                               'text-black': hoveredItem !== 'National Museum of Qatar'
                                           }">National Museum of Qatar</a>
                                    </div>
                                </div>

                            </div>
                            <!-- Right Side image -->
                            <div class="relative">
                                <img src="{{ asset('images/florian-wehde-Do6yoytec5E-unsplash-1-scaled.jpg') }}"
                                    class="h-full object-cover rounded-lg " alt=" Activities image">
                                <div class="absolute top-5 left-5 z-10">
                                    <p class="text-white text-2xl font-bold">Doha Tours & Holidays DMC</p>
                                    <p class="text-white text-xs">Your Trusted Booking Partners.</p>
                                    <button
                                        class="px-8 py-4 text-xs font-semibold text-white bg-orange-500 rounded-full hover:bg-orange-600 transition mt-5">
                                        Get it now
                                    </button>
                                </div>
                            </div>

                        </div>

                    </div>

                </li>

                <li>
                    <a href="{{ route('events.index') }}" class="hover:text-[#FF4B26] transition ">Events</a>
                </li>

            </ul>

        </div>


        <!-- RIGHT SIDE -->

        <div class="flex items-center space-x-5">
                <!-- Cart Button -->
                <button @click="cartOpen = true">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                    </svg>

                </button>
          
            <a href="{{ route('login') }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.2"
                    stroke="currentColor" class="size-8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                </svg>

            </a>

            <a href="tel:+97474740441"
                class="hidden xl:flex items-center px-6 py-3 bg-[#FF4B26] text-white rounded-full hover:bg-orange-700 transition shadow-lg">

                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>

                +974 7474 0441

            </a>

        </div>

    </nav>

    
</header>