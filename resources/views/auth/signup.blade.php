@extends('layouts.master')
@section('content')
    <div style="width: 430px; margin:40px auto; border-radius: 10px;box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);" >
        <h4 style="text-align: center;color: #3282f9">SIGNUP YOUR ACCOUNT</h4>
        <form class="row g-3" action="{{ route('user.register.attempt') }}" method="POST">
            @csrf
            <div class="col-md-12">
                <label for="inputName4" class="form-label">Name</label>
                <input type="text" class="form-control" id="inputName4" name="name">
            </div>
            <div class="col-md-12">
                <label for="inputEmail4" class="form-label">Date of birth</label>
                <input type="date" class="form-control" id="inputDate4" name="date_of_birth">
            </div>
            <div class="col-md-12">
                <label for="inputDate4" class="form-label">Email</label>
                <input type="email" class="form-control" id="inputEmail4" name="email">
            </div>
            <div class="col-12">
                <label for="inputAddress" class="form-label">Address</label>
                <input type="text" class="form-control" id="inputAddress" placeholder="1234 Main St" name="address">
            </div>
            <div class="col-md-12">
                <label for="inputPassword4" class="form-label">Password</label>
                <input type="password" class="form-control" id="inputPassword4" name="password">
            </div>
            <div class="col-6">
                <button type="submit" class="btn btn-primary">Sign in</button>
            </div>
            <div class="col-6">
                <button type="button" class="btn btn-primary" onclick="window.location = '{{ route('auth.login') }}'">Already Have an Account?</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
@endpush
