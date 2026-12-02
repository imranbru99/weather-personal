@extends('layouts.app')

@section('title', 'Skyline')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Austin</p>
        <h1>Skyline</h1>
        <p>Skyline is the sky you actually saw, not a forecast feed: place, condition, and a plan change.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Sky</a>
        </div>
        <ul><li><strong>Place</strong> — stored on each Weather Personal record.</li><li><strong>Condition</strong> — stored on each Weather Personal record.</li><li><strong>Date</strong> — stored on each Weather Personal record.</li><li><strong>Changed a plan</strong> — stored on each Weather Personal record.</li></ul>
    </div>
</section>
@endsection
