@extends('layouts.app')

@php
    $s        = $globalSettings ?? [];
    $name     = $s['owner_name']     ?? config('portfolio.owner.name');
    $role     = $s['owner_title']    ?? config('portfolio.owner.title');
    $location = $s['owner_location'] ?? config('portfolio.owner.location');
    $email    = $s['email']          ?? config('portfolio.owner.email');
    $telegram = $s['telegram']       ?? config('portfolio.owner.telegram');
    $tgUrl    = $s['telegram_url']   ?? 'https://t.me/'.ltrim($telegram, '@');
    $linkedin = $s['linkedin_url']   ?? config('portfolio.owner.linkedin');
    $github   = $s['github_url']     ?? config('portfolio.owner.github');
    $cvReady  = \App\Http\Controllers\CvController::ready();

    // "I build the whole thing. The idea, ..." -> headline + the rest
    $tagline  = $s['owner_tagline'] ?? config('portfolio.owner.tagline');
    [$headline, $subline] = array_pad(preg_split('/(?<=\.)\s+/', $tagline, 2), 2, '');
@endphp

@section('content')
    @include('home.topbar')

    <main id="main">
        @include('home.hero')
        @include('home.glance')
        @include('home.how')
        @include('home.work')
        @include('home.more')
        @include('home.journey')
        @include('home.quotes')
        @include('home.playground')
        @include('home.incident')
        @include('home.contact')
    </main>

    @include('home.footer')
    @include('home.oncall')
@endsection
