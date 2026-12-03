@extends('layouts.app')
@section('title', 'Harborgate')
@section('meta_description', 'In Kathmandu, Harborgate runs Client Billing Lawyer as the daily book of the office, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Kathmandu · Professional services</p>
<h1>Client Billing Lawyer</h1>
<p>In Kathmandu, Harborgate runs Client Billing Lawyer as the daily book of the office, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Harborgate</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Harborgate keeps</h2>
<p class="lede">These six books are the operating record for Client Billing Lawyer. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Client Billing Lawyer</h3><p>Matter, Client, Amount, Window end</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Client Billing Lawyer</h3><p>Account, Contact, Reference, Opened</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Harborgate</h3><p>Money record, Net, Money state, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Kathmandu</h3><p>Person, Hired, Hours this week, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Client Billing Lawyer</h3><p>Supplier, Lead days, Minimum order, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Harborgate</h3><p>Entry, Closed, File reference, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Harborgate Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@client-billing-lawyer.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@client-billing-lawyer.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
