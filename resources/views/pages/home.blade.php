@extends('layouts.app')
@section('title', 'Yarrowdesk')
@section('meta_description', 'Santiago is where Yarrowdesk put Food Business Control Panel. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Santiago · Restaurant</p>
<h1>Food Business Control Panel</h1>
<p>Santiago is where Yarrowdesk put Food Business Control Panel. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Yarrowdesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Yarrowdesk keeps</h2>
<p class="lede">These six books are the operating record for Food Business Control Panel. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Food Business Control Panel</h3><p>Ticket, Table, Course, Bill</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Food Business Control Panel</h3><p>Guest, Favourite dish, Usual covers, Contact</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Yarrowdesk</h3><p>Money record, Paid, Method, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Santiago</h3><p>Person, Active, Skill, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Food Business Control Panel</h3><p>Item, Supplier SKU, Pack quantity, Last cost</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Yarrowdesk</h3><p>Owner, Witness, File reference, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Yarrowdesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@food-business-control-panel.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@food-business-control-panel.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
