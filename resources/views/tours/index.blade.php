<x-front-layout title="Tours Detail">

<div x-data="tourFilter()" x-init="init()">

    {{-- HERO SECTION --}}
    <section class="relative">
{{-- 
        <div class="w-full h-36 bg-white">
            @include('layouts.partials.header')
        </div> --}}

        <img src="/images/Tour/archive-trips.jpg" class="w-full h-[320px] object-cover">

        <div class="absolute top-52 inset-x-0">
            <div class="max-w-7xl mx-auto text-white">

                <p class="text-sm my-4">
                    <a href="/">Home</a> > Private tour
                </p>

                <h1 class="text-4xl font-bold mb-6">
                    Private tour
                </h1>

                {{-- SEARCH BOX --}}
                <!-- KEEP YOUR SEARCH BOX AS IT IS -->
            </div>
        </div>
    </section>

    {{-- FILTER SECTION --}}
    <section class="max-w-7xl mx-auto px-6 py-8">
        <!-- KEEP YOUR FILTER UI SAME -->
    </section>

    {{-- TOUR CARDS --}}
    <section class="max-w-7xl mx-auto px-6 pb-16">
        <!-- KEEP YOUR CARD GRID SAME -->
    </section>

</div>

{{-- SCRIPTS --}}
<script>
    // KEEP YOUR FULL tourFilter() JS HERE (NO CHANGE)
</script>

{{-- @endsection --}}
</x-front-layout>