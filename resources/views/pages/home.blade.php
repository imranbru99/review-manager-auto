@extends('layouts.app')
@section('title', 'Goldenbarn')
@section('meta_description', 'Open Goldenbarn when the garage in Shanghai needs Review Manager Auto handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Shanghai · Automotive</p>
<h1>Review Manager Auto</h1>
<p>Open Goldenbarn when the garage in Shanghai needs Review Manager Auto handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Goldenbarn</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Goldenbarn keeps</h2>
<p class="lede">These six books are the operating record for Review Manager Auto. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Review Manager Auto</h3><p>Job card, Plate, Due, External reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Review Manager Auto</h3><p>Account, Contact, Priority, Location</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Goldenbarn</h3><p>Reference, Approved, Issued, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Shanghai</h3><p>Phone, Hired, Hours this week, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Review Manager Auto</h3><p>Supplier SKU, Last cost, Next delivery, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Goldenbarn</h3><p>Location, Severity, Witness, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Goldenbarn Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@review-manager-auto.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@review-manager-auto.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
