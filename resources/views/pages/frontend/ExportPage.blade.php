@extends('layouts.frontend.MainLayout')

@section('content')
    {{-- hero section --}}
   {{-- HERO SECTION --}}
<div
    class="min-h-screen lg:h-[93vh]
    bg-cover bg-center text-white
    relative overflow-hidden"
    style="background-image: url('{{ asset('storage/' . $hero->background_image) }}');">

    <!-- Overlay -->
    <div class="absolute inset-0 bg-black/40"></div>

    <!-- HERO CONTENT -->
    <div
        class="container mx-auto
        px-5
        py-28 lg:py-0
        flex items-center
        min-h-screen lg:h-full
        relative z-10">

        <div
            class="w-full lg:w-1/2
            flex flex-col gap-5
            text-center lg:text-left">

            <!-- TITLE -->
            <h2
                class="text-2xl sm:text-3xl md:text-4xl lg:text-[44px]
                leading-snug md:leading-tight
                font-bold break-words">
                {{ $hero->title }}
            </h2>

            <!-- SUB TITLE -->
            <p
                class="text-sm sm:text-base md:text-lg lg:text-[22px]
                leading-relaxed">
                {{ $hero->sub_title }}
            </p>

            <!-- BUTTONS -->
            <div
                class="flex flex-col sm:flex-row
                gap-3 w-full sm:w-auto">

                @if ($hero->btn_primary_text)
                    <a href="{{ $hero->btn_primary_link }}"
                        class="w-full sm:w-auto
                        px-6 py-3
                        border border-[#ED1C24]
                        bg-white text-[#ED1C24]
                        font-semibold text-center capitalize
                        hover:bg-[#ED1C24]
                        hover:text-white
                        transition duration-300">
                        {{ $hero->btn_primary_text }}
                    </a>
                @endif

                @if ($hero->btn_secondary_text)
                    <a href="{{ route('export.download', $export->id) }}"
                        class="w-full sm:w-auto
                        px-6 py-3
                        border border-[#ED1C24]
                        bg-white text-[#ED1C24]
                        font-semibold text-center capitalize
                        hover:bg-[#ED1C24]
                        hover:text-white
                        transition duration-300">
                        {{ $hero->btn_secondary_text }}
                    </a>
                @endif

            </div>

        </div>

    </div>

    <!-- RED CONTACT STRIP -->
    <div
        class="absolute bottom-0 left-0
        w-full overflow-hidden z-20">

        <!-- BACKGROUND SHAPE -->
        <div
            class="absolute inset-0 bg-[#ED1C24]
            [clip-path:polygon(0_0,100%_0,100%_100%,0_100%)]
            lg:[clip-path:polygon(6%_0,100%_0,100%_100%,0_100%)]">
        </div>

        <!-- CONTENT -->
        <div
            class="relative z-10
            max-w-7xl mx-auto
            px-4 sm:px-6 lg:px-10
            py-4 md:py-5">

            <div
                class="flex flex-col lg:flex-row
                items-center justify-between
                gap-4 lg:gap-8
                text-center lg:text-left">

                <!-- PHONE -->
                <div
                    class="flex items-center gap-3
                    min-w-0">

                    <i class="fa-solid fa-phone shrink-0"></i>

                    <p
                        class="text-sm md:text-base
                        truncate">
                        {{ $company->tel }}
                    </p>

                </div>

                <!-- EMAIL -->
                <div
                    class="flex items-center gap-3
                    min-w-0">

                    <i class="fa-solid fa-envelope shrink-0"></i>

                    <p
                        class="text-sm md:text-base
                        truncate">
                        {{ $company->email }}
                    </p>

                </div>

                <!-- LOCATION -->
                <div
                    class="flex items-center gap-3
                    min-w-0">

                    <i class="fa-solid fa-location-dot shrink-0"></i>

                    <p
                        class="text-sm md:text-base
                        lg:whitespace-nowrap">
                        {{ $company->location }}
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

    {{-- our target --}}
        <div
            class="my-20 bg-[#0B0B54]
            min-h-[577px]
            flex flex-col items-center justify-center
            relative overflow-hidden
            px-4 py-16 lg:py-24">

            <!-- SECTION TITLE -->
            <div
                class="absolute top-0 left-0
                w-[85%] sm:w-2/3 md:w-1/3 overflow-hidden">

                <div
                    class="absolute inset-0 bg-[#ED1C24]
                    [clip-path:polygon(0_0,100%_0,90%_100%,0_100%)]">
                </div>

                <div
                    class="relative z-10
                    px-4 md:px-6 py-3
                    flex justify-start md:justify-center">

                    <h1
                        class="text-base sm:text-lg md:text-2xl
                        font-bold text-white capitalize">
                        Our Target Buyers
                    </h1>

                </div>

            </div>

            <!-- MAIN CONTENT -->
            <div
                class="w-full max-w-7xl mx-auto
                text-white
                flex flex-col lg:flex-row
                items-center justify-between
                gap-12 lg:gap-20
                px-2 sm:px-5 mt-10">

                {{-- TEXT --}}
                <div
                    class="w-full lg:w-[40%]
                    text-center lg:text-left">

                    <p
                        class="mb-4
                        text-2xl md:text-[30px]
                        font-semibold">
                        We serve:
                    </p>

                    <ul
                        class="list-disc
                        pl-5 space-y-2
                        text-base md:text-[20px]
                        text-left inline-block">

                        <li>Importers &amp; Distributors</li>

                        <li>Supermarkets &amp; Retail Chains</li>

                        <li>
                            F&amp;B brands
                            (coffee, bubble tea, restaurants)
                        </li>

                        <li>Eco-friendly product wholesalers</li>

                    </ul>

                </div>

                {{-- IMAGES --}}
                <div
                    class="w-full lg:w-[60%]
                    flex justify-center">

                    <div class="w-full max-w-2xl">

                        {{-- ROW 1 --}}
                        <div
                            class="grid grid-cols-2
                            gap-3 sm:gap-5">

                            <div class="flex items-end">
                                <img
                                    src="{{ asset('images/photo_2026-05-20_11-03-20.jpg') }}"
                                    class="w-full
                                    h-[180px] sm:h-[240px] md:h-[300px]
                                    object-cover rounded-xl shadow-lg">
                            </div>

                            <div class="flex items-end">
                                <img
                                    src="{{ asset('images/serve2.jpg') }}"
                                    class="w-full
                                    h-[160px] sm:h-[220px] md:h-[250px]
                                    object-cover rounded-xl shadow-lg">
                            </div>

                        </div>

                        {{-- ROW 2 --}}
                        <div
                            class="grid grid-cols-2
                            gap-3 sm:gap-5
                            pt-3 sm:pt-5">

                            <div class="flex justify-end items-start">
                                <img
                                    src="{{ asset('images/serve3.jpg') }}"
                                    class="w-full
                                    h-[170px] sm:h-[220px] md:h-[260px]
                                    object-cover rounded-xl shadow-lg">
                            </div>

                            <div>
                                <img
                                    src="{{ asset('images/serve4.jpg') }}"
                                    class="w-full
                                    h-[200px] sm:h-[260px] md:h-[320px]
                                    object-cover rounded-xl shadow-lg">
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    {{-- product overview --}}
    <div x-data="productViewer({
        products: {{ Js::from($products) }},
        main: {{ Js::from($mainProduct) }}
    })" class="my-20 relative overflow-hidden">

        {{-- SECTION TITLE --}}
        <div class="absolute top-0 left-0 w-2/3 md:w-1/3 overflow-hidden">

            <div class="absolute inset-0 bg-[#ED1C24]
            [clip-path:polygon(0_0,100%_0,90%_100%,0_100%)]">
            </div>

            <div class="relative z-10 px-4 md:px-6 py-3 flex justify-start md:justify-center">
                <h1 class="text-lg md:text-2xl font-bold text-white capitalize" x-text="selected.title">
                </h1>
            </div>

        </div>

        {{-- CONTENT --}}
        <div class="container mx-auto px-5 pt-28">

            <div class="flex flex-col lg:flex-row items-center gap-12">

                {{-- IMAGE --}}
                <div class="w-full lg:w-1/2 space-y-4">

                    <!-- MAIN IMAGE -->
                    <img :src="currentImage" class="w-full h-[300px] md:h-[450px] object-contain shadow-lg rounded-lg">

                    <!-- THUMBNAILS -->
                    <div class="flex gap-3 flex-wrap">

                        <template x-for="(img, index) in currentImages" :key="index">

                            <img :src="img" @click="selectImage(img)"
                                class="w-20 h-20 object-cover cursor-pointer border-2 rounded-md"
                                :class="selectedImage === img ? 'border-red-500' : 'border-gray-300'">

                        </template>

                    </div>

                </div>

                {{-- DETAILS --}}
                <div class="w-full lg:w-1/2 space-y-6">

                    <h2 class="text-3xl md:text-4xl font-bold text-[#0B0B54]">
                        Features
                    </h2>

                    <p class="text-gray-600 leading-relaxed text-lg">
                        100% biodegradable<br />
                        Food-grade & safe<br />
                        No taste impact<br />
                        Strong in hot & cold drinks
                    </p>

                    <h2 class="text-3xl md:text-4xl font-bold text-[#0B0B54]">
                        Product Specifications
                    </h2>

                    {{-- SIZE --}}
                    <div>
                        <p class="mb-3">Sizes:</p>

                        <div class="flex gap-3 flex-wrap">

                            <template x-for="size in sizes" :key="size">

                                <span @click="selectSize(size)" x-text="size"
                                    :class="selectedSize === size ?
                                        'px-2 py-1 rounded-full border border-red-500 text-red-500 cursor-pointer' :
                                        'px-2 py-1 rounded-full border border-gray-300 cursor-pointer'"></span>

                            </template>

                        </div>
                    </div>

                    {{-- COLOR --}}
                    <div>
                        <p class="mb-3">Colors:</p>

                        <div class="flex gap-3 flex-wrap">

                            <template x-for="color in colors" :key="color">

                                <span @click="selectColor(color)" x-text="color"
                                    :class="selectedColor === color ?
                                        'px-2 py-1 rounded-full border border-gray-300 cursor-pointer capitalize' :
                                        'px-2 py-1 rounded-full border border-gray-300 cursor-pointer capitalize'"
                                    :style="selectedColor === color ?
                                        (color.toLowerCase() === 'white' ? {
                                            backgroundColor: '#000',
                                            color: '#fff',
                                            borderColor: '#000'
                                        } : {
                                            backgroundColor: color,
                                            color: '#fff',
                                            borderColor: color
                                        }) :
                                        (color.toLowerCase() === 'white' ? {
                                            backgroundColor: '#fff',
                                            color: '#000',
                                            borderColor: '#ccc'
                                        } : {
                                            backgroundColor: 'transparent',
                                            color: '#000',
                                            borderColor: '#ccc'
                                        })"></span>

                            </template>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>

    {{-- why choose us --}}

    <div class="mb-20 pt-40 relative">

        <!-- SECTION TITLE -->
        <div class="absolute top-58 left-0 w-2/3 md:w-1/3 overflow-hidden z-20">

            <div class="absolute inset-0 bg-[#ED1C24]" style="clip-path: polygon(0 0, 90% 0, 100% 100%, 0 100%);">
            </div>

            <div class="relative z-10 px-4 md:px-6 py-3 flex justify-start md:justify-center">
                <h1 class="text-lg md:text-2xl font-bold text-white capitalize">
                    why choose us
                </h1>
            </div>

        </div>

    </div>

    <!-- BACKGROUND CARD -->
    <div class="relative mt-20 md:mt-32 py-16 md:py-20 overflow-hidden">

        <!-- BLURRED BACKGROUND IMAGE -->
        <div class="absolute inset-0 bg-cover bg-center blur-sm scale-110"
            style="background-image: url('{{ asset('images/herosection.jpg') }}');">
        </div>

        <!-- DARK OVERLAY -->
        <div class="absolute inset-0 bg-[#0B0B54E5]"></div>

        <!-- CONTENT -->
        <div class="relative z-10 px-5 md:px-10">
            <div class="container mx-auto">

                <div class="grid grid-cols-2 md:grid-cols-3 gap-x-8 gap-y-12 md:gap-y-16">

                    {{-- 1 --}}
                    <div class="flex flex-col items-center">
                        <div class="mb-3">
                            <p class="text-red-500 text-5xl md:text-[50px] font-bold">01</p>
                        </div>
                        <div class="text-white text-center">
                            <h2 class="font-bold text-lg md:text-[20px] leading-tight">
                                Direct manufacturer<br>(no middleman)
                            </h2>
                        </div>
                    </div>

                    {{-- 2 --}}
                    <div class="flex flex-col items-center">
                        <div class="mb-3">
                            <p class="text-red-500 text-5xl md:text-[50px] font-bold">02</p>
                        </div>
                        <div class="text-white text-center">
                            <h2 class="font-bold text-lg md:text-[20px] leading-tight">
                                Competitive factory pricing
                            </h2>
                        </div>
                    </div>

                    {{-- 3 --}}
                    <div class="flex flex-col items-center">
                        <div class="mb-3">
                            <p class="text-red-500 text-5xl md:text-[50px] font-bold">03</p>
                        </div>
                        <div class="text-white text-center">
                            <h2 class="font-bold text-lg md:text-[20px] leading-tight">
                                Reliable production capacity
                            </h2>
                        </div>
                    </div>

                    {{-- 4 --}}
                    <div class="flex flex-col items-center">
                        <div class="mb-3">
                            <p class="text-red-500 text-5xl md:text-[50px] font-bold">04</p>
                        </div>
                        <div class="text-white text-center">
                            <h2 class="font-bold text-lg md:text-[20px] leading-tight">
                                Export experience <br>(containers shipped)
                            </h2>
                        </div>
                    </div>

                    {{-- 5 --}}
                    <div class="flex flex-col items-center">
                        <div class="mb-3">
                            <p class="text-red-500 text-5xl md:text-[50px] font-bold">05</p>
                        </div>
                        <div class="text-white text-center">
                            <h2 class="font-bold text-lg md:text-[20px] leading-tight">
                                OEM / Private label available
                            </h2>
                        </div>
                    </div>

                    {{-- 6 --}}
                    <div class="flex flex-col items-center">
                        <div class="mb-3">
                            <p class="text-red-500 text-5xl md:text-[50px] font-bold">06</p>
                        </div>
                        <div class="text-white text-center">
                            <h2 class="font-bold text-lg md:text-[20px] leading-tight">
                                ISO & HACCP standards
                            </h2>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>

    {{-- Production & Quality --}}
    <div class="relative overflow-x-hidden my-20">

        <div class="absolute top-0 right-0 w-2/3 md:w-1/3 overflow-hidden">
            <!-- mirrored background -->
            <div class="absolute inset-0 bg-[#ED1C24] [clip-path:polygon(10%_0,100%_0,100%_100%,0_100%)]"></div>

            <!-- normal content -->
            <div class="relative z-10 px-4 md:px-6 py-3 flex justify-start md:justify-center">
                <h1 class="text-lg md:text-2xl font-bold text-white capitalize break-words">
                    Production & Quality Assurance
                </h1>
            </div>
        </div>

        <div
            class="my-10 max-w-7xl container mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-10 pt-30 pb-20 px-4">

            {{-- Card 1 --}}
            <div class="flex flex-col gap-2">
                <div class="  object-cover flex items-end justify-center"> <img
                        src="{{ asset('images/Modern food-grade factory.jpg') }}" alt=""
                        class="w-full h-[264px]"></div>
                <div class="bg-[#0B0B54] flex items-center justify-center py-3">
                    <p class="text-white text-center">
                        Modern food-grade<br /> factory
                    </p>
                </div>
            </div>

            {{-- Card 2 --}}
            <div class="flex flex-col gap-2">
                <div class="   flex items-end justify-center"><img src="{{ asset('images/Strict hygiene control.png') }}"
                        alt="" class="w-full h-[264px] "></div>
                <div class="bg-[#0B0B54] flex items-center justify-center py-3">
                    <p class="text-white text-center">
                        Strict hygiene<br /> control
                    </p>
                </div>
            </div>

            {{-- Card 3 --}}
            <div class="flex flex-col gap-2">
                <div class="   flex items-end justify-center"><img src="{{ asset('images/International.JPG') }}"
                        alt="" class="w-full h-[264px] "></div>
                <div class="bg-[#0B0B54] flex items-center justify-center py-3">
                    <p class="text-white text-center">
                        International<br /> compliance
                    </p>
                </div>
            </div>

            {{-- Card 4 --}}
            <div class="flex flex-col gap-2">
                <div class="   flex items-end justify-center"><img src="{{ asset('images/Quality inspection.JPG') }}"
                        alt="" class="w-full h-[264px] "></div>
                <div class="bg-[#0B0B54] flex items-center justify-center py-3">
                    <p class="text-white text-center">
                        Quality inspection<br /> before shipment
                    </p>
                </div>
            </div>

        </div>
    </div>

    {{-- market we serve --}}
    <div class="relative">

        <!-- SECTION TITLE -->
        <div class="absolute top-0 left-0 w-2/3 md:w-1/3 overflow-hidden">

            <div class="absolute inset-0 bg-[#ED1C24]
            [clip-path:polygon(0_0,100%_0,90%_100%,0_100%)]">
            </div>

            <div class="relative z-10 px-4 md:px-6 py-3 flex justify-start md:justify-center">
                <h1 class="text-lg md:text-2xl font-bold text-white capitalize">
                    Markets We Serve
                </h1>
            </div>

        </div>

        {{-- CONTENT --}}
        <div
            class="container mx-auto
        flex flex-col lg:flex-row
        items-center justify-around
        gap-10 lg:gap-16
        px-5
        pt-24 sm:pt-28 lg:pt-32
        pb-10">

            {{-- LEFT TEXT --}}
            <div class="w-full lg:w-auto text-center lg:text-left">

                {{-- cambodia --}}
                <div>
                    <p class="text-[#ED1C24] text-lg md:text-xl font-semibold">
                        Cambodia
                    </p>

                    <p class="text-sm md:text-base">
                        Cafes, Hotels, Supermarkets
                    </p>
                </div>

                {{-- international --}}
                <div class="pt-8 md:pt-10">
                    <p class="text-[#ED1C24] text-lg md:text-xl font-semibold">
                        International
                    </p>

                    <p class="text-sm md:text-base leading-relaxed">
                        (Australia, Asia, Europe,
                        Global Buyers)
                    </p>
                </div>

            </div>

            {{-- MAP --}}
            <div class="w-full lg:w-2/3 flex justify-center">

                <img src="{{ asset('images/map.png') }}" alt="map"
                    class="w-full max-w-[900px] h-auto object-contain">

            </div>

        </div>
    </div>

    {{-- form --}}
    <div class="max-w-7xl container mx-auto my-20 px-4 sm:px-5">

        <p class="text-center text-red-500 text-3xl md:text-[40px] mb-10 font-bold">
            Form
        </p>


        <form action="{{ route('contact.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-6">

                {{-- FULL NAME --}}
                <div>
                    <input type="text" name="fullname" placeholder="Full Name" value="{{ old('fullname') }}"
                        class="w-full py-3 bg-[#0B0B54] text-white px-3 outline-none">

                    @error('fullname')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- COMPANY --}}
                <div>
                    <input type="text" name="company" placeholder="Company Name" value="{{ old('company') }}"
                        class="w-full py-3 bg-[#0B0B54] text-white px-3 outline-none">

                    @error('company')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- COUNTRY --}}
                <div class="md:col-span-2">
                    <select name="country" class="w-full py-3 bg-[#0B0B54] text-white px-3 outline-none">

                        <option value="">Select Country</option>

                        @php
                            $countries = [
                                'Afghanistan',
                                'Albania',
                                'Algeria',
                                'Andorra',
                                'Angola',
                                'Antigua and Barbuda',
                                'Argentina',
                                'Armenia',
                                'Australia',
                                'Austria',
                                'Azerbaijan',
                                'Bahamas',
                                'Bahrain',
                                'Bangladesh',
                                'Barbados',
                                'Belarus',
                                'Belgium',
                                'Belize',
                                'Benin',
                                'Bhutan',
                                'Bolivia',
                                'Bosnia and Herzegovina',
                                'Botswana',
                                'Brazil',
                                'Brunei',
                                'Bulgaria',
                                'Cambodia',
                                'Canada',
                                'China',
                                'France',
                                'Germany',
                                'India',
                                'Indonesia',
                                'Italy',
                                'Japan',
                                'Malaysia',
                                'Philippines',
                                'Singapore',
                                'South Korea',
                                'Thailand',
                                'United Kingdom',
                                'United States',
                                'Vietnam',
                            ];
                        @endphp

                        @foreach ($countries as $country)
                            <option value="{{ $country }}" {{ old('country') == $country ? 'selected' : '' }}>
                                {{ $country }}
                            </option>
                        @endforeach
                    </select>

                    @error('country')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- EMAIL --}}
                <div>
                    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}"
                        class="w-full py-3 bg-[#0B0B54] text-white px-3 outline-none">

                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- WHATSAPP --}}
                <div>
                    <input type="text" name="whatsapp" placeholder="WhatsApp" value="{{ old('whatsapp') }}"
                        class="w-full py-3 bg-[#0B0B54] text-white px-3 outline-none">

                    @error('whatsapp')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- PRODUCT --}}
                <div class="md:col-span-2">
                    <select name="product" class="w-full py-3 bg-[#0B0B54] text-white px-3 outline-none">

                        <option value="">Select Product</option>

                        <option value="Rice-Flour Straws">
                            Rice-Flour Straws
                        </option>

                        <option value="Paper Cups & Bowls">
                            Paper Cups & Bowls
                        </option>

                        <option value="Recycled Plastic Cups">
                            Recycled Plastic Cups
                        </option>

                    </select>

                    @error('product')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- QTY --}}
                <div class="md:col-span-2">
                    <input type="number" name="qty" placeholder="Quantity" value="{{ old('qty') }}"
                        class="w-full py-3 bg-[#0B0B54] text-white px-3 outline-none">

                    @error('qty')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- MESSAGE --}}
                <div class="md:col-span-2">
                    <textarea name="message" rows="5" placeholder="Your Message"
                        class="w-full py-3 bg-[#0B0B54] text-white px-3 outline-none resize-none">{{ old('message') }}</textarea>

                    @error('message')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- BUTTON --}}
                <div class="md:col-span-2">
                    <button type="submit"
                        class="w-full bg-red-500 hover:bg-red-600 transition duration-300 text-white py-3 font-semibold">
                        Request Quotation
                    </button>
                </div>

            </div>
        </form>
    </div>

    {{-- gallery --}}
    <div class="my-20 px-4">

        <p class="text-[40px] text-red-500 text-center font-bold mb-10">
            Gallery
        </p>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6 lg:gap-10 container mx-auto max-w-7xl">

            @foreach ($galleries as $gallery)
                @php
                    $images = is_string($gallery->images) ? json_decode($gallery->images, true) : $gallery->images;
                @endphp

                @if (is_array($images))
                    @foreach ($images as $img)
                        <div class="w-full aspect-square overflow-hidden rounded-lg">
                            <img src="{{ asset('storage/' . $img) }}" class="w-full h-full object-cover"
                                alt="gallery image">
                        </div>
                    @endforeach
                @else
                    <div class="w-full aspect-square overflow-hidden rounded-lg">
                        <img src="{{ asset('storage/' . $gallery->images) }}" class="w-full h-full object-cover"
                            alt="gallery image">
                    </div>
                @endif
            @endforeach

        </div>
    </div>

    {{-- faq --}}
    <div class="my-20 ">
        <p class="text-[40px] text-red-500 text-center font-bold mb-10">FAQ (Buyer-Focused)</p>

        <div class="max-w-7xl container  mx-auto grid grid-cols-1 md:grid-cols-2 gap-6 px-2">
            @foreach ($faq as $item)
                <div class="faq-item border rounded-md p-4 bg-[#0B0B54] text-white self-start">
                    <button class="faq-btn w-full flex justify-between font-semibold">
                        {{ $item->title }}
                        <span>+</span>
                    </button>
                    <div class="faq-content hidden mt-3">
                        {{ $item->answer }}
                    </div>
                </div>
            @endforeach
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
<script>
    document.addEventListener("DOMContentLoaded", function() {

        document.querySelectorAll(".faq-btn").forEach(btn => {
            btn.addEventListener("click", function() {

                const parent = this.parentElement;
                const content = parent.querySelector(".faq-content");

                // close all others
                document.querySelectorAll(".faq-content").forEach(item => {
                    if (item !== content) {
                        item.classList.add("hidden");
                        const icon = item.parentElement.querySelector(".faq-btn span");
                        if (icon) icon.textContent = "+";
                    }
                });

                // toggle current
                content.classList.toggle("hidden");

                this.querySelector("span").textContent =
                    content.classList.contains("hidden") ? "+" : "-";
            });
        });

    });

    function productOverview(products, main) {

        return {
            products: products ?? [],

            selected: main ?? products[0] ?? null,

            selectedSize: main?.size ?? products?.[0]?.size ?? null,

            selectedColor: (() => {
                try {
                    return JSON.parse(main?.color ?? '[""]')[0];
                } catch (e) {
                    return '';
                }
            })(),

            selectedImage: '',

            // -------------------
            // SIZES
            // -------------------
            get sizes() {
                return [...new Set(this.products.map(p => p.size).filter(Boolean))];
            },

            // -------------------
            // COLORS (based on size)
            // -------------------
            get colors() {
                return this.products
                    .filter(p => p.size === this.selectedSize)
                    .map(p => {
                        try {
                            return JSON.parse(p.color ?? '[""]')[0];
                        } catch {
                            return '';
                        }
                    })
                    .filter(Boolean);
            },

            // -------------------
            // IMAGES
            // -------------------
            get imagesArray() {
                try {
                    return JSON.parse(this.selected?.images ?? '[]');
                } catch {
                    return [];
                }
            },

            get currentImage() {
                if (this.selectedImage) return this.selectedImage;

                return this.imagesArray.length ?
                    '/storage/' + this.imagesArray[0] :
                    '';
            },

            get currentImages() {
                return this.imagesArray.map(img => '/storage/' + img);
            },

            // -------------------
            // ACTIONS
            // -------------------
            selectImage(img) {
                this.selectedImage = img;
            },

            selectSize(size) {
                this.selectedSize = size;

                const match = this.products.find(p => p.size === size);

                if (match) {
                    this.selected = match;
                    this.selectedColor = JSON.parse(match.color ?? '[""]')[0];
                    this.selectedImage = '';
                }
            },

            selectColor(color) {
                this.selectedColor = color;

                const match = this.products.find(p =>
                    p.size === this.selectedSize &&
                    (() => {
                        try {
                            return JSON.parse(p.color ?? '[""]')[0];
                        } catch {
                            return '';
                        }
                    })() === color
                );

                if (match) {
                    this.selected = match;
                    this.selectedImage = '';
                }
            }
        }
    }

    function productViewer(data) {

        return {

            products: data.products,
            selected: data.main,
            selectedImage: '',
            paper: data.paper,
            recycled: data.recycled,

            selectedSize: data.main.size,
            selectedColor: JSON.parse(data.main.color)[0],

            get sizes() {

                return [...new Set(
                    this.products.map(p => p.size)
                )];
            },

            get colors() {

                return this.products
                    .filter(p => p.size === this.selectedSize)
                    .map(p => JSON.parse(p.color)[0]);
            },

            get currentImage() {
                let images = JSON.parse(this.selected.images || '[]');

                if (this.selectedImage) {
                    return this.selectedImage;
                }

                if (images.length > 0) {
                    return '/storage/' + images[0];
                }

                return '';
            },
            get currentImages() {
                try {
                    let images = JSON.parse(this.selected.images || '[]');

                    return images.map(img => '/storage/' + img);
                } catch (e) {
                    return [];
                }
            },
            selectImage(img) {
                this.selectedImage = img;
            },

            selectSize(size) {

                this.selectedSize = size;

                let matched = this.products.find(p =>
                    p.size === size
                );

                if (matched) {

                    this.selected = matched;

                    this.selectedColor = JSON.parse(matched.color)[0];
                }
            },

            selectColor(color) {

                this.selectedColor = color;

                let matched = this.products.find(p => {

                    let productColor = JSON.parse(p.color)[0];

                    return p.size === this.selectedSize &&
                        productColor === color;
                });

                if (matched) {
                    this.selected = matched;
                }
            }

        }
    }
</script>
