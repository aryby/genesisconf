@extends('layouts.app')

@section('title', 'Author Registration')

@section('content')
    <div class="row" style="margin-top: 40px; margin-bottom: 40px;">
        <div class="span6 offset3">
            <div class="well">
                <h3 class="text-center">Create Account</h3>

                @if ($errors->any())
                    <div class="alert alert-error">
                        <ul style="margin-bottom: 0;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('status'))
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('author.register.store') }}">
                    @csrf

                    <label for="name">Full Name</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                    >

                    <label for="email">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                    >

                    <label for="password">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                    >

                    <label for="password_confirmation">Confirm Password</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                    >

                    <button type="submit" class="btn btn-primary btn-block">
                        Register
                    </button>
                </form>

                <p class="text-center" style="margin-top: 15px; margin-bottom: 0;">
                    <a href="{{ route('login') }}">Already have an account? Login</a>
                </p>
            </div>
        </div>
    </div>
@endsection