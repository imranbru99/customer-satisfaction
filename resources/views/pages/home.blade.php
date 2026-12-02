@extends('layouts.app')

@section('title', 'Scorecard')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Medellin</p>
        <h1>Scorecard</h1>
        <p>Scorecard stores a satisfaction score, the customer, and the reason in their words.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Satisfaction</a>
        </div>
        <ul><li><strong>Customer</strong> — stored on each Customer Satisfaction record.</li><li><strong>Score</strong> — stored on each Customer Satisfaction record.</li><li><strong>Their words</strong> — stored on each Customer Satisfaction record.</li><li><strong>Date</strong> — stored on each Customer Satisfaction record.</li></ul>
    </div>
</section>
@endsection
