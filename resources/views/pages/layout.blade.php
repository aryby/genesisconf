@extends('layouts.app')

@section('content')
    <div class="row-fluid">
        <div class="span12">
            <div class="titleborder">
                <div>@yield('page-title')</div>
            </div>
            @hasSection('page-intro')
                <p class="lead">@yield('page-intro')</p>
            @endif
            @yield('page-content')
        </div>
    </div>
@endsection
