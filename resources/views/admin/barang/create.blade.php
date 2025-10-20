@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-2xl">
    <h2 class="text-2xl font-bold mb-6">Tambah Barang Baru</h2>

    <form action="{{ route('admin.barang.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Nama Barang</label>
            <input type="text" name="nama_barang" class="w-full px-3 py-2 border rounded" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Kategori</label>
            <input type="text" name="kategori" placeholder="Contoh: minuman, makanan" class="w-full px-3 py-2 border rounded" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Harga (Rp)</label>
            <input type="number" name="harga" class="w-full px-3 py-2 border rounded" min="0" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Stok Awal</label>
            <input type="number" name="stok" class="w-full px-3 py-2 border rounded" min="0" required>
        </div>
        <div class="mb-6">
            <label class="block text-gray-700 mb-2">Supplier</label>
            <select name="id_supplier" class="w-full px-3 py-2 border rounded" required>
                <option value="">-- Pilih Supplier --</option>
                @foreach($suppliers as $s)
                    <option value="{{ $s->id_supplier }}">{{ $s->nama_supplier }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex space-x-3">
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Simpan
            </button>
            <a href="{{ route('admin.barang.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection