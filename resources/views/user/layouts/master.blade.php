@extends('layouts.master')
@push('styles')
    <style>
        .nav-item {
            /* border: 1px solid rgb(0, 0, 0); */
            border-radius: 10px;
            box-shadow: 0 5px 5px rgba(0, 0, 0, 0.15);
            margin: 5px 0px 5px 30px;
        }
    </style>
@endpush
@section('content')
    <div style="border-radius: 10px;box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);">
        <ul class="nav nav-pills">
            <li class="nav-item">
                <a class="nav-link " aria-current="page" href="{{ route('auth.login') }}">FACEBOOK</a>
            </li>
            <li class="nav-item">
                <a class="nav-link " aria-current="page" href="#">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">Reels</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">Requests</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">Notifications</a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button"
                    aria-expanded="false">{{ auth()->user()->name }}</a>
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
