@extends('layouts.head')
@section('main-content')


    <h1 class="text-primary">Foods</h1>

    <div class="row cols-3">
        @foreach ($foods as $food)
        <div class="col">
            <div class="border border-1 p-3 rounded-2 h-100">
                <div>
                    <img class="w-100" src="{{asset($food['image1']) }}" alt="">
                </div>
                <div class="h4">
                    <a href="/food/show">
                        {{ $food['name'] }}
                    </a>
                </div>
                <div>
                    <i class="bi bi-like"></i>
                    {{ $food['like_count'] }}
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endsection