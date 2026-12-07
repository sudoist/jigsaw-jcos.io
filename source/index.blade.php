@extends('_layouts.main')

@section('body')
    <h1>Handpicked</h1>

    <hr class="border-b my-6">

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

        @foreach ($posts->where('featured', true)->take(3) as $featuredPost)
            <div>

                <div class="flex flex-col mb-4">
                    @if ($featuredPost->cover_image)
                        <a
                                href="{{ $featuredPost->getUrl() }}"
                                title="Read more - {{ $featuredPost->title }}"
                                class="text-[#a9a9b3] font-extrabold hover:text-[#b99128]"
                        >
                            <img src="{{ $featuredPost->cover_image }}" alt="{{ $featuredPost->title }} cover image"
                                 class="mb-6 w-full rounded-2xl">
                        </a>
                    @endif

                    <p class="text-gray-200 font-medium my-2">
                        {{ $featuredPost->getDate()->format('F j, Y') }}
                    </p>

                    <h2 class="text-3xl mt-0">
                        <a
                                href="{{ $featuredPost->getUrl() }}"
                                title="Read more - {{ $featuredPost->title }}"
                                class="text-[#a9a9b3] font-extrabold hover:text-[#b99128]"
                        >{{ $featuredPost->title }}</a>
                    </h2>

                    <p class="mb-4 mt-0 text-gray-400">{{ $featuredPost->description }}</p>
                </div>

            </div>
        @endforeach
    </div>

    @include('_components.support-cta')

    @php($posts = $posts->where('featured', false)->sortByDesc('date')->take(8))

    <h1>Recent Posts</h1>

    <hr class="border-b my-6">

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        @foreach ($posts as $post)
            <div>
                @include('_components.post-preview-inline')
            </div>
        @endforeach
    </div>

@stop
