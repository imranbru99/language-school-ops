@extends('layouts.app')
@section('title', 'Riverhall')
@section('meta_description', 'Open Riverhall when the desk in Johannesburg needs Language School handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Johannesburg · Local business</p>
<h1>Language School</h1>
<p>Open Riverhall when the desk in Johannesburg needs Language School handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Riverhall</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Riverhall keeps</h2>
<p class="lede">These six books are the operating record for Language School. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Language School</h3><p>Job title, Booked for, Charge, Due</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Language School</h3><p>Account, Contact, Window start, Window end</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Riverhall</h3><p>Currency, Money note, Due, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Johannesburg</h3><p>Skill, Overtime ok, Badge, Language</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Language School</h3><p>Tax number, Last cost, Lead days, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Riverhall</h3><p>Location, Follow up, Witness, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Riverhall Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@language-school-ops.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@language-school-ops.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
