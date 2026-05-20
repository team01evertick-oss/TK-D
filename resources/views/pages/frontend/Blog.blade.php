@extends('layouts.frontend.MainLayout')

@section('content')
    <div class="py-16 px-4 sm:px-6 bg-gray-50 min-h-screen">

        {{-- TITLE --}}
        <h1 class="text-3xl font-bold text-center mb-10 capitalize">
            Blog
        </h1>

        {{-- GRID --}}
        <div class="container mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            {{-- STATIC CARD --}}
            <div class="group relative w-full">

                {{-- TOP BAR --}}
                <div
                    class="absolute top-[-10px] right-0 w-[85%] h-[22px] bg-[#0B0B54] z-50 transition-all duration-500 group-hover:w-[90%] group-hover:bg-[#ED1C24]
                    [clip-path:polygon(0_0,100%_0,100%_100%,10%_100%)]">
                </div>

                {{-- BOTTOM BAR --}}
                <div
                    class="absolute bottom-[190px]
                    left-0 w-[85%] h-[22px] bg-[#0B0B54] z-50 transition-all duration-500
                    group-hover:w-[90%] group-hover:bg-[#ED1C24]
                    [clip-path:polygon(0_0,90%_0,100%_100%,0_100%)]">
                </div>

                {{-- IMAGE --}}
                <div class="relative overflow-hidden">

                    {{-- BLUR BACKGROUND --}}
                    <div class="absolute inset-0 scale-110">
                        <img src="{{ asset('images/rice-straw.png') }}" alt="blur background"
                            class="w-full h-full object-cover blur-sm opacity-40">
                    </div>

                    {{-- MAIN IMAGE --}}
                    <img src="{{ asset('images/rice-straw.png') }}"
                        class="relative z-10 w-full h-[220px] sm:h-[260px] md:h-[300px] object-contain"
                        alt="Rice Flour Drinking Straws">

                </div>

                {{-- INFO --}}
                <div class="flex flex-col justify-center items-center gap-3 py-6 px-4 h-[200px]">

                    <p class="font-semibold text-[17px] md:text-[19px] line-clamp-1 text-center">
                        Rice straw vs Paper straw
                    </p>

                    <p class="text-sm text-gray-600 pb-3 line-clamp-3 break-words w-full ">
                        Rice straws are a durable, eco-friendly alternative that stays strong in hot and cold drinks, offering a better and more stable drinking experience than paper straws.
                    </p>

                    {{-- BUTTON --}}
                    <a href="{{ url('/blog/rice-straw-vs-paper-straw') }}"
                        class="mt-auto bg-[#0B0B54] w-full text-white text-center py-2 rounded hover:bg-red-600 transition">

                        View Details

                    </a>

                </div>

            </div>

            {{-- DYNAMIC BLOGS --}}
            @forelse ($blog as $blog)
                <div class="group relative w-full">

                    {{-- TOP BAR --}}
                    <div
                        class="absolute top-[-10px] right-0 w-[85%] h-[22px] bg-[#0B0B54] z-50 transition-all duration-500 group-hover:w-[90%] group-hover:bg-[#ED1C24]
                        [clip-path:polygon(0_0,100%_0,100%_100%,10%_100%)]">
                    </div>

                    {{-- BOTTOM BAR --}}
                    <div
                        class="absolute bottom-[190px]
                        left-0 w-[85%] h-[22px] bg-[#0B0B54] z-50 transition-all duration-500
                        group-hover:w-[90%] group-hover:bg-[#ED1C24]
                        [clip-path:polygon(0_0,90%_0,100%_100%,0_100%)]">
                    </div>

                    {{-- IMAGE --}}
                    <div class="relative overflow-hidden">

                        {{-- BLUR BACKGROUND --}}
                        <div class="absolute inset-0 scale-110">
                            <img src="{{ asset('storage/' . $blog->image) }}" alt="blur background"
                                class="w-full h-full object-cover blur-sm opacity-40">
                        </div>

                        {{-- MAIN IMAGE --}}
                        <img src="{{ asset('storage/' . $blog->image) }}"
                            class="relative z-10 w-full h-[220px] sm:h-[260px] md:h-[300px] object-contain"
                            alt="{{ $blog->title }}">

                    </div>

                    {{-- INFO --}}
                    <div class="flex flex-col justify-center items-center gap-3 py-6 px-4 h-[200px]">

                        <p class="font-semibold text-[17px] md:text-[19px] line-clamp-1 text-center">
                            {{ $blog->title }}
                        </p>

                        <p class="text-sm text-gray-600 pb-3 line-clamp-3 break-words w-full ">
                            {{ $blog->short_description }}
                        </p>

                        {{-- BUTTON --}}
                        <a href="{{ url('/blog/' . $blog->slug) }}"
                            class="mt-auto bg-[#0B0B54] w-full text-white text-center py-2 rounded hover:bg-red-600 transition">

                            View Details

                        </a>

                    </div>

                </div>

            @empty

                <p class="text-center col-span-3 text-gray-500">
                    No blog found
                </p>
            @endforelse

        </div>

    </div>
@endsection
