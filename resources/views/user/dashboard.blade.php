@extends('user.layouts.master')


@section('dashboard-content')
<div class="container pt-3">
    @foreach ($post as $singlepost)
        <div class="pb-3">
            <div class="card " style="width: 30rem;  ">
                {{-- @if ($singlepost->name) --}}
                    <h5 class="card-title px-3 py-2">{{  $singlepost->user->name }}</h5>
                {{-- @endif --}}
                @if ($singlepost->attachment)
                    <img src="{{ asset($singlepost->attachment) }}" class="card-img-top px-3" alt="post"
                        style="border-radius: 10px;">
                @endif
                <div class="card-body" style="border-radius: 10px;box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);">
                    <p class="card-text px-2">{{ $singlepost->description }}</p>
                    <p class="card-text px-2">{{ $singlepost->updated_at->diffForHumans()}}</p>
                    @if ($singlepost->user_id == auth()->user()->id)
                        <a href="{{ route('post.edit',$singlepost->id) }}"><button type="button" class="btn btn-outline-info px-3">EDIT</button></a>
                        <form action="{{ route('post.destroy',$singlepost->id) }}" method="POST" class="form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')" style="margin-left:290px;">Delete</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

    @endforeach
    {{ $post->links() }}
    </div>
@endsection
@push('styles')
    <style>
        .form{
            display: inline-block;
        }
        .container{
            /* border: 2px solid black; */
            width: 32rem;
        }
    </style>
@endpush

{{-- <a href="{{ route('post.edit',$singlepost->id) }}" class="btn btn-primary">Edit</a> --}}
