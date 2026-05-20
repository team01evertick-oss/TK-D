@extends('layouts.frontend.MainLayout')

@section('content')
    {{-- hero section --}}
    <div class="h-[93vh] bg-cover bg-center text-white relative"
        style="background-image: url('{{ asset('storage/' . $hero->background_image) }}');">

        <div class="absolute inset-0 bg-black/40"></div>

        <!-- RED STRIP -->
        <div class="absolute bottom-0 right-0 w-full lg:w-8/10 overflow-hidden">

            <div class="absolute inset-0 bg-[#ED1C24]
        [clip-path:polygon(10%_0,100%_0,100%_100%,0_100%)]">
            </div>

            <div
                class="relative z-10 px-5 md:pl-15 lg:pl-20 2xl:pl-40 py-4 md:py-6 flex flex-col md:flex-row items-center justify-between gap-3 text-sm md:text-base">

                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-phone "></i>
                    <p class="break-all">{{ $company->tel }}</p>
                </div>

                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-envelope "></i>
                    <p class="break-all">{{ $company->email }}</p>
                </div>

                {{-- <div class="flex items-center gap-2 text-center md:text-left">
                    <i class="fa-solid fa-bullhorn "></i>
                    <p class="text-xs md:text-sm lg:text-base">
                        {{ $company->description }}
                    </p>
                </div> --}}

                <div class="flex items-center gap-2 text-center md:text-left">
                    <i class="fa-solid fa-location-dot text-white"></i>
                    <p class="text-xs md:text-sm lg:text-base">
                        {{ $company->location }}
                    </p>
                </div>

            </div>
        </div>

        <!-- HERO CONTENT -->
        <div class="container mx-auto px-5 flex items-center h-full relative z-10">
            <div class="w-full lg:w-1/2 flex flex-col gap-5 text-center md:text-left">

                <h2
                    class="text-xl sm:text-2xl md:text-4xl lg:text-[44px]
                       leading-snug md:leading-tight font-bold break-words">
                    {{ $hero->title }}
                </h2>

                <p class="text-sm sm:text-base md:text-lg lg:text-[22px] leading-relaxed">
                    {{ $hero->sub_title }}
                </p>

                <!-- Buttons -->
                <div class="flex flex-col sm:flex-row gap-3 w-full">
                    @if ($hero->btn_primary_text)
                        <a href={{ $hero->btn_primary_link }}
                            class="w-full sm:w-auto px-6 py-3 border border-[#ED1C24]
                          bg-white text-[#ED1C24] font-semibold text-center capitalize">
                            {{ $hero->btn_primary_text }}
                        </a>
                    @endif

                    @if ($hero->btn_secondary_text)
                        <a href={{ $hero->btn_secondary_link }}
                            class="w-full sm:w-auto px-6 py-3 border border-[#ED1C24]
                          bg-white text-[#ED1C24] font-semibold text-center capitalize">
                            {{ $hero->btn_secondary_text }}
                        </a>
                    @endif

                </div>
            </div>
        </div>
    </div>

    <div class="my-20">
        <div class=" mx-auto  grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-8 px-10 py-20">

            {{-- CARD --}}
            <div
                class="bg-white shadow-lg overflow-hidden flex flex-col gap-4 hover:-translate-y-1 transition duration-300">

                {{-- IMAGE --}}
                <div class=" h-[260px] relative">
                    {{-- image here --}}
                    <img src="{{ asset('images/Manufacturing Activities.jpg') }}"
                        class="w-full h-full object-cover">
                </div>

                {{-- CONTENT --}}
                <div class="bg-[#0B0B54] text-white p-6 flex-1 flex flex-col">

                    <h3 class="text-xl font-semibold mb-5">
                        Manufacturing Activities
                    </h3>

                    <div class="space-y-2 text-sm leading-relaxed pb-3">
                        <p>From locally sourced Cambodian rice to export-ready products, TK&D follows a professional
                            manufacturing process using food-grade machinery, strict quality control, reliable packaging,
                            and international-standard logistics to ensure safe and sustainable production for global
                            markets.</p>
                    </div>
                    <a href="{{ url('/activity/manufacturing') }}"
                        class="text-white bg-red-500 w-full py-1.5 mt-auto text-center">
                        Find Out More
                    </a>

                </div>
            </div>

            {{-- CARD 2 --}}
            <div
                class="bg-white shadow-lg overflow-hidden flex flex-col gap-4 hover:-translate-y-1 transition duration-300">

                {{-- IMAGE --}}
                <div class="h-[260px] relative">
                    {{-- image here --}}
                    <img src="{{ asset('images/Staff Training.JPG') }}" class="w-full h-full object-cover">
                </div>

                {{-- CONTENT --}}
                <div class="bg-[#0B0B54] text-white p-6 flex-1 flex flex-col">

                    <h3 class="text-xl font-semibold mb-5">
                        Staff Training
                    </h3>

                    <div class="space-y-2 text-sm leading-relaxed">
                        <p>TK&D continuously invests in staff training and skill development to ensure high production
                            standards, food safety awareness, operational efficiency, and consistent product quality across
                            every stage of manufacturing.</p>
                    </div>
                    <a href="{{ url('/activity/training') }}"
                        class="text-white bg-red-500 w-full py-1.5 mt-auto text-center">
                        Find Out More
                    </a>

                </div>
            </div>

            {{-- CARD 2 --}}
            <div
                class="bg-white shadow-lg overflow-hidden flex flex-col gap-4 hover:-translate-y-1 transition duration-300">

                {{-- IMAGE --}}
                <div class="h-[260px] relative">
                    {{-- image here --}}
                    <img src="{{ asset('images/Customer Relationship.jpg') }}" class="w-full h-full object-cover">
                </div>

                {{-- CONTENT --}}
                <div class="bg-[#0B0B54] text-white p-6 flex-1 flex flex-col">

                    <h3 class="text-xl font-semibold mb-5">
                        Customer Relationship
                    </h3>

                    <div class="space-y-2 text-sm leading-relaxed">
                        <p>TK&D values long-term partnerships by providing responsive communication, reliable product
                            supply, flexible OEM solutions, and dedicated support to meet the needs of distributors,
                            retailers, and international buyers worldwide.</p>
                    </div>
                    <a href="{{ url('/activity/relationship') }}"
                        class="text-white bg-red-500 w-full py-1.5 mt-auto text-center">
                        Find Out More
                    </a>

                </div>
            </div>


            {{-- CARD 3 --}}
            <div
                class="bg-white shadow-lg overflow-hidden flex flex-col gap-4 hover:-translate-y-1 transition duration-300">

                {{-- IMAGE --}}
                <div class="h-[260px] relative">
                    {{-- image here --}}
                    <img src="{{ asset('images/Export & Distribution.JPG') }}" class="w-full h-full object-cover">
                </div>

                {{-- CONTENT --}}
                <div class="bg-[#0B0B54] text-white p-6 flex-1 flex flex-col">

                    <h3 class="text-xl font-semibold mb-5">
                        Export & Distribution
                    </h3>

                    <div class="space-y-2 text-sm leading-relaxed">
                        <p>TK&D supports local and international distribution through reliable export logistics, scalable
                            production capacity, and professional supply chain management tailored for global partners and
                            wholesale buyers.</p>
                    </div>
                    <a href="{{ url('/activity/export') }}"
                        class="text-white bg-red-500 w-full py-1.5 mt-auto text-center">
                        Find Out More
                    </a>

                </div>
            </div>

            {{-- CARD 4 --}}
            <div
                class="bg-white shadow-lg overflow-hidden flex flex-col gap-4 hover:-translate-y-1 transition duration-300">

                {{-- IMAGE --}}
                <div class="h-[260px] relative">
                    {{-- image here --}}
                    <img src="{{ asset('images/CSR.png') }}" class="w-full h-full object-cover">
                </div>

                {{-- CONTENT --}}
                <div class="bg-[#0B0B54] text-white p-6 flex-1 flex flex-col">

                    <h3 class="text-xl font-semibold mb-5">
                        CSR
                    </h3>

                    <div class="space-y-2 text-sm leading-relaxed">
                        <p>TK&D is committed to sustainable business practices by supporting eco-friendly production,
                            reducing plastic waste, and contributing to environmental responsibility and community
                            well-being through sustainable solutions.</p>
                    </div>
                    <a href="{{ url('/activity/csr') }}" class="text-white bg-red-500 w-full py-1.5 mt-auto text-center">
                        Find Out More
                    </a>

                </div>
            </div>
        </div>
    </div>

    <!-- CTA SECTION -->
    <div class="relative text-white py-20 text-center overflow-hidden"
        style="background-image: url('{{ asset('images/herosection.jpg') }}');
           background-size: cover;
           background-position: center;">


        <div class="absolute inset-0 bg-[#0B0B54]/75"></div>

        <!-- TEXT -->
        <h2 class="text-[40px]  font-bold mb-8 relative z-10">
            Looking for a<br />
            reliable eco-friendly supplier?
        </h2>

        <!-- BUTTON -->
        <a href="/contact-us#contact"
            class="inline-block mt-10 bg-[#ED1C24] w-[269px]  py-3 font-semibold relative z-10 hover:bg-red-700 transition text-[20px] capitalize">
            Request Quotation
        </a>


    </div>
@endsection
