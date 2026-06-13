@extends('layouts.app')

@section('content')

@php
    $nomorWa = '6281234567890';

    $pesan = 'Halo admin, saya tertarik dengan produk '
        . $product->name .
        ' harga Rp ' .
        number_format($product->price, 0, ',', '.') .
        '. Saya ingin order.';

    $linkWa = 'https://wa.me/' . $nomorWa .
        '?text=' . urlencode($pesan);
@endphp

<main class="container">
    <div class="detail-card">
        <div>
@if($product->image)

    <img
        src="{{ asset('storage/' . $product->image) }}"
        alt="{{ $product->name }}"
        class="detail-image">

@else

    <img
        src="https://via.placeholder.com/800x600?text=Produk"
        alt="Produk"
        class="detail-image">

@endif
</div>
<div class="detail-body">
    <div class="category">
    Kategori: {{ $product->category->name }}
</div>
 <h1>{{ $product->name }}</h1>
 <div class="detail-price">
    Rp {{ number_format($product->price, 0, ',', '.') }}
</div>
<div class="detail-stock">
    Stok tersedia: {{ $product->stock }}
</div>
<h3>Deskripsi Produk</h3>

<div class="description">
    {{ $product->description }}
</div>
<div class="button-group">
    <a href="{{ route('home') }}"
   class="btn btn-back">
    Kembali
</a>
<a href="{{ $linkWa }}"
   target="_blank"
   class="btn btn-wa">
    Order Sekarang via WhatsApp
</a>

</div>
</div>
</div>

</main>
@endsection