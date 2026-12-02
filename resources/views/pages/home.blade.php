@extends('layouts.app')

@section('title', 'Onefocus')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Lisbon</p>
        <h1>Onefocus</h1>
        <p>Onefocus records a single block of attention, what you refused, and when the block ended.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Focus</a>
        </div>
        <ul><li><strong>Intention</strong> — stored on each Focus Mode App record.</li><li><strong>Minutes</strong> — stored on each Focus Mode App record.</li><li><strong>What you refused</strong> — stored on each Focus Mode App record.</li><li><strong>Finished</strong> — stored on each Focus Mode App record.</li><li><strong>Review</strong> — stored on each Focus Mode App record.</li></ul>
    </div>
</section>
@endsection
