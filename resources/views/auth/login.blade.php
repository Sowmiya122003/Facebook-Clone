@extends('layouts.master')
<div style="width: 430px; margin:40px auto; border-radius: 10px;box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);">
    <h4 style="text-align: center; color: #3282f9;">Login</h4>
    <form class="row g-3" action="{{ route('auth.attempt') }}" method="POST">
        @csrf
        <div class="col-md-12">
            <label for="inputEmail4" class="form-label">Email</label>
            <input type="email" class="form-control" id="inputEmail4" name="email">
        </div>
        <div class="col-md-12">
            <label for="inputPassword4" class="form-label">Password</label>
            <input type="password" class="form-control" id="inputPassword4" name="password">
        </div>
        <div class="col-6">
                <button type="submit" class="btn btn-primary">Login</button>
            </div>
            <div class="col-6">
                <button type="button" class="btn btn-primary" onclick="window.location = '{{ route('user.register') }}'">Don't Have an Account?</button>
            </div>
    </form>
</div>

