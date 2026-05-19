@extends('layouts.master')
@section('content')
    <div style="width: 430px; margin:40px auto; border-radius: 10px;box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);">
        <form class="row g-3" action="{{ route('mailverification') }}" method="POST">
            @csrf
            <div class="col-md-12 px-3">
                <label for="inputEmail4" class="form-label">Email</label>
                <input type="email" class="form-control" id="inputEmail4" name="email">
            </div>
            <button class="btn btn-primary" type="submit">Send Link</button>
        </form>
    </div>
@endsection
