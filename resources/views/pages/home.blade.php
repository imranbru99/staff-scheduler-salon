@extends('layouts.app')
@section('title', 'Hearthfield')
@section('meta_description', 'Staff Scheduler Salon at Hearthfield is how a Penang salon opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Penang · Salon and wellness</p>
<h1>Staff Scheduler Salon</h1>
<p>Staff Scheduler Salon at Hearthfield is how a Penang salon opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Hearthfield</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Hearthfield keeps</h2>
<p class="lede">These six books are the operating record for Staff Scheduler Salon. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Staff Scheduler Salon</h3><p>Service, Stylist, Retail added, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Staff Scheduler Salon</h3><p>Account, Contact, Owner, Handler</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Hearthfield</h3><p>Payer, Due, Net, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Penang</h3><p>Role title, Hourly rate, Hired, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Staff Scheduler Salon</h3><p>Item, Pack quantity, Preferred, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Hearthfield</h3><p>Location, Follow up, What happened, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Hearthfield Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@staff-scheduler-salon.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@staff-scheduler-salon.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
