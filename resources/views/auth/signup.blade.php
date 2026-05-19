@extends('layouts.master')
@section('content')
    <div style="width: 430px; margin:40px auto; border-radius: 10px;box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);" >
        <h4 style="text-align: center;color: #3282f9; padding-top: 3px" class="pt-3">SIGNUP YOUR ACCOUNT</h4>
        <form class="row g-3" action="{{ route('user.register.attempt') }}" method="POST">
            @csrf
            <div class="col-md-12 px-3">
                <label for="inputName4" class="form-label">Name</label>
                <input type="text" class="form-control" id="inputName4" name="name">
                @error('name')
                <span>{{ $message }}</span>
                @enderror
            </div>
            <div class="col-md-12 px-3">
                <label for="inputDate4" class="form-label">Date of birth</label>
                <input type="date" class="form-control" id="inputDate4" name="date_of_birth">
                @error('date_of_birth')
                <span>{{ $message }}</span>
                @enderror
            </div>
            <div class="col-md-12 px-3">
                <label for="inputEmail4" class="form-label">Email</label>
                <input type="email" class="form-control" id="inputEmail4" name="email">
                @error('email')
                <span>{{ $message }}</span>
                @enderror
            </div>
            <div class="col-12 px-3">
                <label for="inputAddress" class="form-label">Address</label>
                <input type="text" class="form-control" id="inputAddress" placeholder="1234 Main St" name="address">
            </div>
            <div class="col-md-12 px-3">
                <label for="inputPassword4" class="form-label">Password</label>
                <input type="password" class="form-control" id="inputPassword4" name="password">
                @error('password')
                <span>{{ $message }}</span>
                @enderror
            </div>
            <div class="col-5 px-3" style="margin-left: 150px">
                <button type="submit" class="btn btn-primary">Sign in</button>
            </div>
            <div class="col-6 pb-3" style="margin-left: 100px">
                <small>Already Have an Account?<a href="{{ route('auth.login') }}">Login</a></small>
                {{-- <button type="button" class="btn btn-primary" onclick="window.location = '{{ route('user.register') }}'"></button> --}}
            </div>
        </form>
    </div>
@endsection
@push('styles')
<style>
    span{
        color: red;
        margin-top: 2px;
        font-weight: 300;
    }
</style>
@endpush

@push('scripts')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
{{-- <script>
    $(document).ready(function(){
        $('#inputDate4').on('change',function(e){
            let date_of_birth = new Date($(this).val());
            let current_date = new Date();
            let age = current_date.getFullYear() - date_of_birth.getFullYear();
            console.log(age);
            // console.log(typeof(current_date));
        })
    })
</script> --}}

@endpush
