@extends('pages.layout')

@section('title', 'GENESIS 2027 - Submission Received')
@section('page-title', 'Submission received')

@section('page-content')
    <div class="alert alert-success" role="status">
        <p>Thank you. Your submission <strong>{{ $paperId }}</strong> has been received on {{ now()->format('j F Y') }}.</p>
        <p>You will receive confirmation at the e-mail addresses listed for the authors. The review decision is expected by 30 April 2027.</p>
        <p>New accounts must verify their e-mail address before accessing the author portal.</p>
    </div>
    <p><a class="btn btn-primary" href="{{ route('filament.author.pages.dashboard') }}">Open author portal</a>
        <a class="btn" href="{{ route('home') }}">Return to the conference website</a></p>
@endsection
