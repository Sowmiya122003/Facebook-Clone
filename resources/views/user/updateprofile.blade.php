@extends('layouts.master')
<div style="width: 430px; margin:40px auto; border-radius: 10px;box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);">
        {{-- <h4 style="text-align: center;color: #3282f9">SIGNUP YOUR ACCOUNT</h4> --}}

    @if($errors->any())
        @foreach ($errors->all() as  $error)
            <div>{{ $error }}</div>
        @endforeach
    @endif

    <form class="row g-3" action="{{ route('user.update',$user->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="col-md-12">
            <label for="inputName4" class="form-label">Name</label>
            <input type="text" class="form-control" id="inputName4" name="name" value="{{$user->name}}">
        </div>
        <div class="col-md-6">
            <label for="inputEmail4" class="form-label">Date of birth</label>
            <input type="date" class="form-control" id="inputDate4" name="date_of_birth" value="{{ $user->date_of_birth }}">
        </div>
        <div class="col-md-6">
            <label for="inputAge4" class="form-label">Age</label>
            <input type="number" class="form-control" id="inputAge4" name="age" value="{{$user->age}}" disabled>
        </div>
        <div class="col-md-12">
            <label for="inputDate4" class="form-label">Email</label>
            <input type="email" class="form-control" id="inputEmail4" name="email" value="{{ $user->email }}">
        </div>
        <div class="col-12">
            <label for="inputAddress" class="form-label">Address/label>
            <input type="text" class="form-control" id="inputAddress" placeholder="1234 Main St" name="address" value="{{$user->address}}">
        </div>
        <div class="col-md-12">
            <label for="inputPassword4" class="form-label">Password</label>
            <input type="text" class="form-control" id="inputPassword4" name="password">
        </div>
        <div class="col-6">
            <button type="submit" class="btn btn-primary">Update</button>
        </div>
    </form>
</div>
