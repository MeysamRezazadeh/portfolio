@extends('layouts.app')

@section('title', 'Not found · Meysam Rezazadeh')

@section('content')
<main class="notfound">
    <p class="kicker"><span class="dot dot-fail" aria-hidden="true"></span> 404</p>
    <h1 class="section-title">Nothing is running at this address.</h1>
    <p class="section-lede">The site is a single page now, so older links land here.</p>
    <a href="{{ url('/') }}" class="btn btn-signal">Go to the page</a>
</main>
@endsection
