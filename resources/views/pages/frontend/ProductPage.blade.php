@extends('layouts.frontend.MainLayout')

@section('content')
    <!-- HERO -->
    <div class="min-h-[85vh] lg:min-h-[93vh] bg-cover bg-center text-white relative flex items-center"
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
        <div class="container mx-auto px-5 relative z-10 pt-20 pb-10 lg:pt-0">
            <div class="max-w-2xl lg:w-1/2 flex flex-col gap-5 text-center md:text-left mx-auto lg:mx-0">
                <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-[44px] font-bold leading-tight">
                    {{ $hero->title }}
                </h2>
                <p class="text-base sm:text-lg md:text-xl lg:text-[22px] leading-relaxed">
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

        <!-- TABS -->
        <div class="absolute bottom-[-45px] md:bottom-[-55px] left-1/2 -translate-x-1/2 w-full max-w-5xl px-4 lg:px-0">
            <div id="tabButtons" class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-6">
            </div>
        </div>
    </div>
    {{-- MAIN PRODUCT --}}
    <div x-data="productViewer({
        products: {{ Js::from($products) }},
        main: {{ Js::from($mainProduct) }}
    })" class="my-20 relative overflow-hidden">

        {{-- SECTION TITLE --}}
        <div id="rice-straw" class="absolute top-0 left-0 w-2/3 md:w-1/3 overflow-hidden">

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

    {{-- PAPER PRODUCT --}}
    <div class="my-20 relative overflow-hidden">

        {{-- TITLE --}}
        <div id="paper" class="absolute top-0 left-0 w-2/3 md:w-1/3 overflow-hidden">

            <div class="absolute inset-0 bg-[#ED1C24]
        [clip-path:polygon(0_0,100%_0,90%_100%,0_100%)]">
            </div>

            <div class="relative z-10 px-4 md:px-6 py-3 flex justify-start md:justify-center">
                <h1 class="text-lg md:text-2xl font-bold text-white capitalize">
                    {{ $paper->title }}
                </h1>
            </div>

        </div>

        <div class="container mx-auto px-5 pt-28">

            <div class="flex flex-col lg:flex-row gap-12 items-start">

                {{-- LEFT --}}
                <div class="w-full lg:w-1/2">

                    @php
                        $paperImages = collect(json_decode($paper->images, true) ?? []);
                    @endphp

                    {{-- MAIN IMAGE --}}
                    <img id="paper-main-image" src="{{ asset('storage/' . ($paperImages[0] ?? '')) }}"
                        class="w-full h-[400px] object-contain rounded-lg shadow-lg">

                    {{-- SUB IMAGES --}}
                    <div class="grid grid-cols-5 gap-3 mt-5">

                        @foreach ($paperImages->take(5) as $img)
                            <img src="{{ asset('storage/' . $img) }}"
                                onclick="document.getElementById('paper-main-image').src=this.src"
                                class="w-full h-24 object-cover rounded-lg border cursor-pointer hover:border-red-500 transition">
                        @endforeach

                    </div>

                </div>

                {{-- RIGHT --}}
                <div class="w-full lg:w-1/2 space-y-6">

                    <h2 class="text-3xl md:text-4xl font-bold text-[#0B0B54]">
                        Product Specifications
                    </h2>

                    <ul class="text-gray-600 leading-relaxed text-lg list-disc pl-6 space-y-2">
                        <li>16oz</li>
                        <li>20oz</li>
                        <li>22oz</li>
                    </ul>

                </div>

            </div>

            {{-- OTHER IMAGES --}}
            <div class="grid grid-cols-2 md:grid-cols-5 gap-5 mt-10">

                @foreach ($paperImages->skip(5) as $img)
                    <img src="{{ asset('storage/' . $img) }}" class="w-full h-60 object-cover rounded-xl shadow-lg">
                @endforeach

            </div>

        </div>

    </div>

    {{-- RECYCLED PRODUCT --}}
    <div class="my-20 relative overflow-hidden">

        {{-- TITLE --}}
        <div id="recycled" class="absolute top-0 left-0 w-2/3 md:w-1/3 overflow-hidden">

            <div class="absolute inset-0 bg-[#ED1C24]
        [clip-path:polygon(0_0,100%_0,90%_100%,0_100%)]">
            </div>

            <div class="relative z-10 px-4 md:px-6 py-3 flex justify-start md:justify-center">
                <h1 class="text-lg md:text-2xl font-bold text-white capitalize">
                    {{ $recycled->title }}
                </h1>
            </div>

        </div>

        <div class="container mx-auto px-5 pt-28">

            @php
                $recycledImages = json_decode($recycled->images, true) ?? [];
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                @foreach ($recycledImages as $img)
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden">

                        <img src="{{ asset('storage/' . $img) }}" class="w-full h-[300px] object-contain">

                    </div>
                @endforeach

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
            contact us
        </a>


    </div>
@endsection
<script>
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
