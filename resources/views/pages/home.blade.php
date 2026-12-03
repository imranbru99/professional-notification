@extends('layouts.app')
@section('title', 'Oakgate')
@section('meta_description', 'Open Oakgate when the office in Warsaw needs Professional Notification handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Warsaw · Professional services</p>
<h1>Professional Notification</h1>
<p>Open Oakgate when the office in Warsaw needs Professional Notification handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Oakgate</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Oakgate keeps</h2>
<p class="lede">These six books are the operating record for Professional Notification. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Professional Notification</h3><p>Matter, Client, Window end, Approved</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Professional Notification</h3><p>Account, Contact, Reference, Channel</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Oakgate</h3><p>Money record, Paid, Method, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Warsaw</h3><p>Person, Active, Skill, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Professional Notification</h3><p>Item, Supplier SKU, Pack quantity, Last cost</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Oakgate</h3><p>Owner, Severity, Next step, Extra note</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Oakgate Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@professional-notification.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@professional-notification.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
