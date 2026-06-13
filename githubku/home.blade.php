@extends('layouts.app')

@section('content')

<section class="hero"> 
    <h1>Belanja Mudah Langsung via WhatsApp</h1> 
    <p>Pilih produk favoritmu, klik tombol order, lalu langsung chat admin.</p> 
</section>

<main class="container" id="produk"> 
    <h2 class="section-title"> Produk Terbaru </h2>
    @if($products->count() > 0)
    <div class="grid">
        @foreach($products as $product) 
        @php 
        $nomorWa = '6281234567890'; 
        $pesan = 'Halo admin, saya mau pesan produk ' . $product->name . ' dengan harga Rp ' . number_format($product->price, 0, ',', '.') . '. Apakah masih tersedia?'; 
        $linkWa = 'https://wa.me/' . $nomorWa . '?text=' . urlencode($pesan); 
        @endphp
        <div class="card"> 
            @if($product->image) <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"> @else <img src="https://via.placeholder.com/600x400?text=Produk" alt="Produk"> 
            
            @endif
            <div class="card-body"> 
                <div class="category"> {{ $product->category->name }} 
                </div>
                <h3>{{ $product->name }}</h3>
                <div class="price"> Rp {{ number_format($product->price, 0, ',', '.') }} 
                </div>
                <div class="stock"> Stok: {{ $product->stock }} 
                </div>
                <div class="button-group"> 
                    <a href="{{ route('product.detail', $product->slug) }}" class="btn btn-detail"> Detail 
                    </a>
                    <a href="{{ $linkWa }}" target="_blank" class="btn btn-wa"> Order WA 
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else 
    <div class="empty"> 
    <h3>Belum ada produk</h3> 
    <p>Silakan tambah produk dari halaman admin. </p> 
</div>
    @endif
</main>
@endsection
