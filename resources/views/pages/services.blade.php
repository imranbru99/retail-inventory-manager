@extends('layouts.app')
@section('title', 'Retail Inventory Manager')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Retail Inventory Manager is the operating desk Northlane uses in Dhaka for retail work: customers, stock, money, and the people on the shop.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Retail Inventory Manager</h3><p>SKU, Bin, On hand, Reorder at</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Retail Inventory Manager</h3><p>Shopper, Loyalty code, Visits, Spend</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Northlane</h3><p>Money record, Payer, Issued, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dhaka</h3><p>Person, Role title, Hourly rate, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Retail Inventory Manager</h3><p>Supplier, Item, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Northlane</h3><p>Entry, Happened, Location, File reference</p></div></a></div>
</div></section>
@endsection
