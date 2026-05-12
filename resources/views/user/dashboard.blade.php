@extends('user.layouts.master')


@section('dashboard-content')
    @foreach ($posts as $singlepost)
        <div class="card" style="width: 30rem; margin:30px 0px 0px 30px;">
            @if ($singlepost->attachment)
                <img src="{{ asset($singlepost->attachment) }}" class="card-img-top" alt="post"
                    style="border-radius: 10px;">
            @endif
            <div class="card-body" style="border-radius: 10px;box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);">
                <h5 class="card-title">{{  $singlepost->user->name }}</h5>
                <p class="card-text">{{ $singlepost->description }}</p>
                <a href="{{ route('post.edit') }}" class="btn btn-primary">Update</a>
            </div>
        </div>
    @endforeach
@endsection
@push('styles')
<style>

</style>
@endpush
