@extends('layouts.app')
@section('title', 'Beaconandco')
@section('meta_description', 'Beaconandco in Austin: For healthcare in Austin, Beaconandco uses Clinic White Label instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Austin · Healthcare</p>
<h1>Clinic White Label</h1>
<p>Beaconandco in Austin: For healthcare in Austin, Beaconandco uses Clinic White Label instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Beaconandco</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Beaconandco keeps</h2>
<p class="lede">These six books are the operating record for Clinic White Label. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Clinic White Label</h3><p>Chart, Clinician, Fee, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Clinic White Label</h3><p>Patient, Chart, Visits, Next visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Beaconandco</h3><p>Currency, Late fee, Approved, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Austin</h3><p>Emergency contact, Shift, Hired, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Clinic White Label</h3><p>Supplier SKU, Next delivery, Preferred, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Beaconandco</h3><p>Witness, Minutes, Visible to the team, Next step</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Beaconandco Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@clinic-white-label.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@clinic-white-label.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
