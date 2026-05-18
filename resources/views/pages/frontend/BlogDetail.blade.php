@extends('layouts.frontend.MainLayout')

@section('content')
{{-- BACK BUTTON --}}
    <div class="my-10 container mx-auto">
        <a href="{{ url()->previous() }}"
           class="text-red-500 hover:underline">
            ← Back
        </a>
    </div>

<div class="max-w-5xl mx-auto py-16 px-6">


    {{-- IMAGE --}}
    <div class="w-full h-[420px] bg-gray-200 rounded-xl overflow-hidden mb-8">
        <img src="{{ asset('storage/' . $blog->image) }}"
             class="w-full h-full object-contain">
    </div>

    {{-- TITLE --}}
    <h1 class="text-3xl font-bold mb-4">
        {{ $blog->title }}
    </h1>



    {{-- SHORT DESCRIPTION --}}
    {{-- <p class="text-gray-600 mb-6">
        {{ $blog->short_description }}
    </p> --}}

    {{-- FULL DESCRIPTION (CKEditor) --}}
    <div class="prose max-w-none">
        {!! $blog->description !!}
    </div>

    {{-- GALLERY --}}
    @if(!empty($blog->images))
        <div class="mt-10 grid grid-cols-2 md:grid-cols-3 gap-4">

            @foreach($blog->images as $img)
                <img src="{{ asset('storage/' . $img) }}"
                     class="w-full h-40 object-contain rounded-lg shadow-lg">
            @endforeach

        </div>
    @endif



</div>

@endsection
