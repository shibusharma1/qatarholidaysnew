<section class="w-full bg-[#f5f5f5] py-16 overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
        <div class="grid lg:grid-cols-2 gap-10 items-stretch">

            {{-- LEFT SIDE - FAQ --}}
            <div>
                <p class="text-sm tracking-widest text-gray-500 uppercase mb-4">FAQS</p>
                <h2 class="text-4xl font-semibold mb-10">
                    Frequently Asked Questions
                </h2>

                @php
                    $faqs = [
                        [
                            'question' => 'How do I book a tour?',
                            'answer' => 'You can book directly from our website or contact our support team for assistance.'
                        ],
                        [
                            'question' => 'Can I customize my trip?',
                            'answer' => 'Yes! We offer fully customizable tour packages tailored to your needs.'
                        ],
                        [
                            'question' => 'What makes Doha Tours different?',
                            'answer' => 'We provide premium experiences with professional guides and flexible itineraries.'
                        ],
                        [
                            'question' => 'Do you arrange group or corporate tours?',
                            'answer' => 'Absolutely. We handle private, group, and corporate travel arrangements.'
                        ],
                        [
                            'question' => 'Do you offer multilingual guides?',
                            'answer' => 'Yes, we have guides who speak multiple languages for your comfort.'
                        ],
                    ];
                @endphp

                <div class="space-y-4">
                    @foreach($faqs as $index => $faq)
                        <details class="group border-b border-gray-300 pb-4">
                            <summary class="flex justify-between items-center cursor-pointer list-none">
                                <span class="text-lg font-medium">
                                    {{ $faq['question'] }}
                                </span>
                                <span class="text-2xl transition-transform duration-300 group-open:rotate-45">
                                    +
                                </span>
                            </summary>

                            <p class="mt-4 text-gray-600 leading-relaxed">
                                {{ $faq['answer'] }}
                            </p>
                        </details>
                    @endforeach
                </div>
            </div>

            {{-- RIGHT SIDE - CURVED IMAGE --}}
            <div class="relative h-full min-h-[500px] flex">

                {{-- IMAGE WRAPPER (this will be clipped) --}}
                <div class="absolute inset-0 curved-image overflow-hidden">
                    <img src="{{ asset('images/florian-wehde-Do6yoytec5E-unsplash-1-scaled.jpg') }}"
                        class="w-full h-full object-cover" alt="Doha Tours">

                    {{-- Dark Overlay --}}
                    <div class="absolute inset-0 bg-black/40"></div>
                </div>

                {{-- CONTENT (NOT clipped) --}}
                <div class="relative z-10 flex flex-col justify-center top-36 left-32  px-10 text-white w-full">
                    <h3 class="text-4xl font-semibold leading-tight mb-6">
                        Do you need <br> any help?
                    </h3>

                    <a href="#hero" class="bg-orange-500 hover:bg-orange-600 transition px-6 py-3 rounded-full w-fit">
                        Contact us
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>