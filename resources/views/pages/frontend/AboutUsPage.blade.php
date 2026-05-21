@extends('layouts.frontend.MainLayout')

@section('content')
    {{-- hero section --}}
   <div id="tabsRoot" class="relative overflow-hidden">

    <!-- HERO -->
    <section
        class="relative min-h-screen lg:min-h-[93vh]
        bg-cover bg-center flex items-center text-white"
        style="background-image: url('{{ asset('storage/' . $hero->background_image) }}');">

        <!-- OVERLAY -->
        <div class="absolute inset-0 bg-black/50"></div>

        <!-- CONTENT -->
        <div
            class="container mx-auto
            px-4 sm:px-6 lg:px-8
            relative z-10
            pt-28 pb-40 md:pb-28 lg:pb-20">

            <div
                class="max-w-3xl
                mx-auto lg:mx-0
                text-center lg:text-left">

                <h2
                    class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl
                    font-bold leading-tight">

                    {{ $hero->title }}

                </h2>

                <p
                    class="mt-5
                    text-base sm:text-lg md:text-xl lg:text-2xl
                    leading-relaxed text-gray-200">

                    {{ $hero->sub_title }}

                </p>

            </div>
        </div>

        <!-- TABS -->
        <div
            class="absolute
            left-1/2 -translate-x-1/2
            bottom-[-120px] sm:bottom-[-90px] md:bottom-[-70px]
            w-full max-w-6xl
            px-4 sm:px-6 lg:px-8
            z-20">

            <div
                id="tabButtons"
                class="grid grid-cols-2 md:grid-cols-4 gap-4">

                <!-- CARD -->
                <!--
                <div class="bg-white rounded-2xl shadow-xl p-5 min-h-[170px] flex flex-col items-center justify-center text-center">
                    icon
                    title
                </div>
                -->

            </div>

        </div>

    </section>

    <!-- SPACE FOR FLOATING TABS -->
    <div class="h-[140px] sm:h-[110px] md:h-[80px]"></div>

    <!-- CONTENT -->
    <section
        class="container mx-auto
        px-4 sm:px-6 lg:px-8
        py-12 md:py-20">

        <h3
            id="tabTitle"
            class="text-2xl md:text-3xl font-bold text-center mb-8">
        </h3>

        <div
            id="tabContent"
            class="max-w-5xl mx-auto">
        </div>

    </section>

</div>

<!-- CTA SECTION -->
<section
    class="bg-[#0B0B54]
    text-white
    py-14 md:py-20
    mt-10 md:mt-20
    overflow-hidden">

    <div
        class="container mx-auto
        px-4 sm:px-6 lg:px-8
        text-center">

        <h2
            class="max-w-4xl mx-auto
            text-lg sm:text-xl md:text-2xl lg:text-4xl
            font-bold leading-relaxed">

            “From local agricultural resources to global markets,
            TK&D transforms rice into sustainable solutions
            that reduce plastic waste.”

        </h2>

    </div>

</section>

    {{-- team --}}
   <div class="py-20 relative">

    <!-- SECTION TITLE -->
    <div class="absolute top-10 md:top-20 left-0 w-2/3 md:w-1/3 overflow-hidden">

        <div
            class="absolute inset-0 bg-[#ED1C24]
            [clip-path:polygon(0_0,100%_0,90%_100%,0_100%)]">
        </div>

        <div class="relative z-10 px-4 md:px-6 py-3 flex justify-start md:justify-center">
            <h1 class="text-lg md:text-2xl font-bold text-white capitalize">
                Team Work
            </h1>
        </div>

    </div>

    <!-- TEAM SECTION -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 pt-16 lg:pt-28">

        <!-- TOP 2 MEMBERS -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-6xl mx-auto">

            @foreach ($teams->slice(0, 2) as $member)

                <div
                    class="text-center border border-gray-200 bg-white overflow-hidden">

                    <!-- IMAGE -->
                    <div class="relative bg-gray-50">

                        <img
                            src="{{ asset('storage/' . $member->image) }}"
                            alt="{{ $member->name }}"

                            class="
                                w-full
                                h-auto
                                object-contain
                                object-center

                                max-h-[450px]
                                xl:max-h-[650px]
                                2xl:max-h-[750px]
                            ">

                        <!-- RED SHAPE -->
                        <div
                            class="absolute bottom-0 right-0
                            w-1/3 sm:w-1/4 h-[24px] overflow-hidden">

                            <div
                                class="absolute inset-0 bg-[#ED1C24]
                                [clip-path:polygon(20%_100%,100%_100%,100%_0%,40%_0%)]">
                            </div>

                        </div>

                    </div>

                    <!-- TEXT -->
                    <div class="py-5 px-3">

                        <p
                            class="text-[#ED1C24]
                            font-semibold
                            text-lg sm:text-xl">

                            {{ $member->name }}

                        </p>

                        <p
                            class="text-[#0B0B54]
                            text-sm sm:text-base">

                            {{ $member->role }}

                        </p>

                    </div>

                </div>

            @endforeach

        </div>

        <!-- MIDDLE 3 MEMBERS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-10">

            @foreach ($teams->slice(2, 3) as $member)

                <div
                    class="text-center border border-gray-200 bg-white overflow-hidden">

                    <div class="relative bg-gray-50">

                        <img
                            src="{{ asset('storage/' . $member->image) }}"
                            alt="{{ $member->name }}"

                            class="
                                w-full
                                h-auto
                                object-contain
                                object-center

                                max-h-[380px]
                                xl:max-h-[520px]
                            ">

                        <div
                            class="absolute bottom-0 right-0
                            w-1/3 sm:w-1/4 h-[24px] overflow-hidden">

                            <div
                                class="absolute inset-0 bg-[#ED1C24]
                                [clip-path:polygon(20%_100%,100%_100%,100%_0%,40%_0%)]">
                            </div>

                        </div>

                    </div>

                    <div class="py-4 px-3">

                        <p
                            class="text-[#ED1C24]
                            font-semibold
                            text-lg">

                            {{ $member->name }}

                        </p>

                        <p
                            class="text-[#0B0B54]
                            text-sm sm:text-base">

                            {{ $member->role }}

                        </p>

                    </div>

                </div>

            @endforeach

        </div>

        <!-- LAST 4 MEMBERS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-10">

            @foreach ($teams->slice(5, 4) as $member)

                <div
                    class="text-center border border-gray-200 bg-white overflow-hidden">

                    <div class="relative bg-gray-50">

                        <img
                            src="{{ asset('storage/' . $member->image) }}"
                            alt="{{ $member->name }}"

                            class="
                                w-full
                                h-auto
                                object-contain
                                object-center

                                max-h-[320px]
                                xl:max-h-[450px]
                            ">

                        <div
                            class="absolute bottom-0 right-0
                            w-1/3 sm:w-1/4 h-[24px] overflow-hidden">

                            <div
                                class="absolute inset-0 bg-[#ED1C24]
                                [clip-path:polygon(20%_100%,100%_100%,100%_0%,40%_0%)]">
                            </div>

                        </div>

                    </div>

                    <div class="py-4 px-3">

                        <p
                            class="text-[#ED1C24]
                            font-semibold
                            text-base lg:text-lg break-words">

                            {{ $member->name }}

                        </p>

                        <p
                            class="text-[#0B0B54]
                            text-sm sm:text-base break-words">

                            {{ $member->role }}

                        </p>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</div>

    {{-- certificate --}}
    <div class="bg-[#0B0B54] py-20">

        <div class="max-w-8xl container mx-auto px-10 space-y-16 lg:px-3">

            @foreach ($certificate as $item)
                <div>

                    {{-- TITLE --}}
                    <div class="mb-8 text-center">

                        <h2 class="text-3xl font-bold text-white">
                            {{ $item->title }}
                        </h2>

                        <div class="w-full h-2 bg-gray-400 mt-4 rounded-full"></div>

                    </div>

                    {{-- IMAGES --}}
                    <div class="flex flex-wrap gap-8 justify-around items-start lg:justify-between lg:gap-3">

                        @if ($item->images)
                            @foreach ($item->images as $image)
                                <div class="group">

                                    <img src="{{ asset('storage/' . $image) }}"
                                        class="h-[200px] lg:h-[330px] xl:h-[400px]
    w-full object-contain
    group-hover:scale-105 transition duration-300" />

                                </div>
                            @endforeach
                        @endif

                    </div>

                </div>
            @endforeach

        </div>

    </div>

    <!-- CTA SECTION -->
    <div class="relative text-white py-20 text-center overflow-hidden mt-20"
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


<!-- PURE JAVASCRIPT -->
<script>
    const tabs = [{
            title: 'Company Overview',
            icon: '/icons/achievement.png',
            type: 'list',
            items: [
                'Founded in 2020',
                'Founder: Mrs. Tit Sokhom',
                'Factory size: 10,900 sqm',
                'Location: Pursat Province'
            ]
        },
        {
            title: 'Vision',
            icon: '/icons/light-bulb.png',
            type: 'text',
            content: 'To become a leading Southeast Asian manufacturer of sustainable drinking straws.'
        },
        {
            title: 'Mission',
            icon: '/icons/research.png',
            type: 'list',
            items: [
                'Produce eco-friendly products',
                'Support Cambodian farmers',
                'Expand globally',
                'Promote sustainability'
            ]
        },
        {
            title: 'Core Values',
            icon: '/icons/values.png',
            type: 'list',
            items: [
                'Sustainability',
                'Quality',
                'Innovation',
                'Integrity',
                'Community Impact'
            ]
        }
    ];

    let active = 0;

    function renderTabs() {
        const container = document.getElementById("tabButtons");

        container.innerHTML = tabs.map((tab, index) => `
        <button onclick="setActive(${index})"
            class="w-full h-[140px] bg-white flex flex-col items-center justify-center gap-2
                   rounded-lg shadow-sm hover:shadow-md transition-all duration-300
                   cursor-pointer select-none
                   ${active === index ? 'text-[#ED1C24] ring-2 ring-[#ED1C24]' : ''}">

            <img src="${tab.icon}" class="w-8 h-8 object-contain pointer-events-none">

            <p class="text-sm font-medium text-center text-black pointer-events-none">
                ${tab.title}
            </p>

        </button>
    `).join("");

        renderContent();
    }

    function renderContent() {
        const title = document.getElementById("tabTitle");
        const content = document.getElementById("tabContent");

        const tab = tabs[active];

        title.innerText = tab.title;

        if (tab.type === "list") {
            content.innerHTML = `
            <ul class="space-y-3 text-gray-700 text-lg text-left list-disc list-inside max-w-3xl mx-auto">
                ${tab.items.map(item => `<li>${item}</li>`).join("")}
            </ul>
        `;
        } else {
            content.innerHTML = `
            <p class="text-gray-700 text-lg max-w-3xl mx-auto">
                ${tab.content}
            </p>
        `;
        }
    }

    function setActive(index) {
        active = index;
        renderTabs();
    }

    // INIT
    document.addEventListener("DOMContentLoaded", () => {
        renderTabs();
    });
</script>
