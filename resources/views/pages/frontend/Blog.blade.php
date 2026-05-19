@extends('layouts.frontend.MainLayout')

@section('content')
    <div class="py-16 px-6 bg-gray-50 min-h-screen">

        {{-- TITLE --}}
        <h1 class="text-3xl font-bold text-center mb-10 capitalize">
            Blog
        </h1>

        {{-- GRID --}}
        <div class="container mx-auto grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="group relative">

                {{-- <div class="relative">

                    <img src="{{ asset('images/herosection.jpg') }}"
                        class="w-full h-[220px] sm:h-[260px] md:h-[300px] object-contain" alt="Rice Flour Drinking Straws">
                    <!-- TOP BAR -->
                    <div
                        class="absolute top-[-10px] right-0 w-[85%] h-[22px] bg-[#0B0B54] z-50 transition-all duration-500 group-hover:w-[90%] group-hover:bg-[#ED1C24]
                        [clip-path:polygon(0_0,100%_0,100%_100%,10%_100%)]">
                    </div>

                    <!-- BOTTOM BAR -->
                    <div
                        class="absolute bottom-[-10px] left-0 w-[85%] h-[22px] bg-[#0B0B54] z-50 transition-all duration-500 group-hover:w-[90%] group-hover:bg-[#ED1C24]
                        [clip-path:polygon(0_0,90%_0,100%_100%,0_100%)]">
                    </div>

                </div> --}}
                <div>
                        <!-- TOP BAR -->
                        <div
                            class="absolute top-[-10px] right-0 w-[85%] h-[22px] bg-[#0B0B54] z-50 transition-all duration-500 group-hover:w-[90%] group-hover:bg-[#ED1C24]
                        [clip-path:polygon(0_0,100%_0,100%_100%,10%_100%)]">
                        </div>

                        <!-- BOTTOM BAR -->
                        <div
                            class="absolute bottom-[185px] left-0 w-[85%] h-[22px] bg-[#0B0B54] z-50 transition-all duration-500 group-hover:w-[90%] group-hover:bg-[#ED1C24]
                        [clip-path:polygon(0_0,90%_0,100%_100%,0_100%)]">
                        </div>

                        <div class="relative overflow-hidden">

                            <img src="{{ asset('images/herosection.jpg') }}"
                                class="w-full h-[220px] sm:h-[260px] md:h-[300px] object-contain"
                                alt="Rice Flour Drinking Straws">
                            {{-- BLUR BACKGROUND IMAGE --}}
                            <div class="absolute inset-0 scale-110">
                                <img src="{{ asset('images/herosection.jpg') }}" alt="blur background"
                                    class="w-full h-full object-cover blur-sm opacity-40">
                            </div>


                        </div>
                    </div>

                <!-- INFO -->
                <div class="flex flex-col justify-center items-center gap-3 py-6 px-4 h-[200px]">

                    <p class="font-semibold text-[17px] md:text-[19px] line-clamp-1">Rice straw vs Paper straw</p>
                    <p class="text-sm text-gray-600 pb-4 line-clamp-3 break-words w-[450px]">
                            Rice straw vs Paper straw
                        </p>
                    {{-- BUTTON --}}
                    <a href="{{ url('/blog/rice-straw-vs-paper-straw') }}"
                        class="mt-auto bg-[#0B0B54] w-full text-white text-center py-2 rounded hover:bg-red-600 transition">

                        View Details

                    </a>

                </div>

            </div>

            @forelse ($blog as $blog)
                <div class="group relative">
                    <div>
                        <!-- TOP BAR -->
                        <div
                            class="absolute top-[-10px] right-0 w-[85%] h-[22px] bg-[#0B0B54] z-50 transition-all duration-500 group-hover:w-[90%] group-hover:bg-[#ED1C24]
                        [clip-path:polygon(0_0,100%_0,100%_100%,10%_100%)]">
                        </div>

                        <!-- BOTTOM BAR -->
                        <div
                            class="absolute bottom-[185px] left-0 w-[85%] h-[22px] bg-[#0B0B54] z-50 transition-all duration-500 group-hover:w-[90%] group-hover:bg-[#ED1C24]
                        [clip-path:polygon(0_0,90%_0,100%_100%,0_100%)]">
                        </div>

                        <div class="relative overflow-hidden">

                            <img src="{{ asset('storage/' . $blog->image) }}"
                                class="w-full h-[220px] sm:h-[260px] md:h-[300px] object-contain"
                                alt="Rice Flour Drinking Straws">
                            {{-- BLUR BACKGROUND IMAGE --}}
                            <div class="absolute inset-0 scale-110">
                                <img src="{{ asset('storage/' . $blog->image) }}" alt="blur background"
                                    class="w-full h-full object-cover blur-sm opacity-40">
                            </div>


                        </div>
                    </div>

                    <!-- INFO -->
                    <div class="flex flex-col justify-center items-center gap-3 py-6 px-4 h-[200px]">

                        <p class="font-semibold text-[17px] md:text-[19px] line-clamp-1">{{ $blog->title }}</p>
                        <p class="text-sm text-gray-600 pb-4 line-clamp-3 break-words w-[450px]">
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
