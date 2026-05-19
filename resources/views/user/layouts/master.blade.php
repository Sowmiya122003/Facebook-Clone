@extends('layouts.master')
@push('styles')
    <style>
        .navigation{
            /* border-radius: 10px; */
            height: 50px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
            background-color: rgb(147, 147, 147);
            /* color: rgb(255, 255, 255) */
        }
    </style>
@endpush
@section('content')
    <div class="navigation">
        <ul class="nav nav-pills">
            <li class="nav-item px-4">
                <a class="nav-link " aria-current="page" href="{{ route('post.index') }}">FACEBOOK</a>
            </li>
            <li class="nav-item dropdown" style="margin-left: 1000px">
                <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button"
                    aria-expanded="false" style="margin-top: -40px; margin-left:60px;">{{ auth()->user()->name }}</a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('user.edit', auth()->user()->id) }}">Edit Profile</a></li>
                    <li><a class="dropdown-item" href="{{ route('post.create') }}">Add New Post</a></li>
                    {{-- <li><a class="dropdown-item" href="#">Edit Post</a></li> --}}
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item" href="{{ route('auth.logout') }}">Logout</a></li>
                </ul>
            </li>
        </ul>
    </div>
    <div class="dashboard-content">
        @yield('dashboard-content')
    </div>
@endsection
