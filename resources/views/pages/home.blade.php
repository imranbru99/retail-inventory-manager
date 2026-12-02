@extends('layouts.app')
@section('title', 'Northlane')
@section('meta_description', 'Retail Inventory Manager is the operating desk Northlane uses in Dhaka for retail work: customers, stock, money, and the people on the shop.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Dhaka · Retail</p>
<h1>Retail Inventory Manager</h1>
<p>Retail Inventory Manager is the operating desk Northlane uses in Dhaka for retail work: customers, stock, money, and the people on the shop.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Northlane</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Northlane keeps</h2>
<p class="lede">These six books are the operating record for Retail Inventory Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Retail Inventory Manager</h3><p>SKU, Bin, On hand, Reorder at</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Retail Inventory Manager</h3><p>Shopper, Loyalty code, Visits, Spend</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Northlane</h3><p>Money record, Payer, Issued, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dhaka</h3><p>Person, Role title, Hourly rate, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Retail Inventory Manager</h3><p>Supplier, Item, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Northlane</h3><p>Entry, Happened, Location, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Northlane Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@retail-inventory-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@retail-inventory-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
