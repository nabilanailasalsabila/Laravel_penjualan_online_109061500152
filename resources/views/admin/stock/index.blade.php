@extends('layouts.admin')

@section('title', 'Stok & Barang Masuk')

@section('content')
<h1>Stok & Barang Masuk</h1>

@if ($errors->any())
    <div class="card" style="margin-bottom: 16px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <form method="POST" action="{{ route('admin.stock.store') }}">
        @csrf
        <label>Produk
            <select class="input" name="product_id" required>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                        {{ $product->name }} ({{ $product->sku }}) - Stok: {{ $product->stock }}
                    </option>
                @endforeach
            </select>
        </label>

        <label>Jumlah Masuk
            <input class="input" type="number" name="quantity" value="{{ old('quantity') }}" min="1" required>
        </label>

        <label>Tanggal / Waktu Masuk
            <input class="input" type="datetime-local" name="movement_at" value="{{ old('movement_at', now()->format('Y-m-d\TH:i')) }}" required>
        </label>

        <label>Catatan
            <input class="input" type="text" name="note" value="{{ old('note') }}">
        </label>

        <button class="btn" type="submit">Catat Barang Masuk</button>
    </form>
</div>
@endsection