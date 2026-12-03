@extends('layouts.app')
@section('title', 'Northloft')
@section('meta_description', 'Open Northloft when the salon in Buenos Aires needs Weekly Salon Review handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Buenos Aires · Salon and wellness</p>
<h1>Weekly Salon Review</h1>
<p>Open Northloft when the salon in Buenos Aires needs Weekly Salon Review handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Northloft</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Northloft keeps</h2>
<p class="lede">These six books are the operating record for Weekly Salon Review. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Weekly Salon Review</h3><p>Service, Stylist, Retail added, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Weekly Salon Review</h3><p>Account, Contact, Opened, Priority</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Northloft</h3><p>Payer, Due, Money state, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Buenos Aires</h3><p>Role title, Phone, Hired, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Weekly Salon Review</h3><p>Item, Last cost, Next delivery, Supply note</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Northloft</h3><p>Witness, Next step, Happened, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Northloft Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@weekly-salon-review.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@weekly-salon-review.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
