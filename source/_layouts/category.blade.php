@extends('_layouts.main')

@section('body')
    <h1>{{ $page->title }}</h1>

    <div class="text-2xl border-b border-blue-200 mb-6 pb-10">
        @yield('content')
    </div>

    @php($postsInCategory = $page->posts($posts)->sortByDesc('date')->values())

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        @foreach ($postsInCategory as $post)
            <div>
                @include('_components.post-preview-inline')
            </div>
        @endforeach
    </div>

@stop
