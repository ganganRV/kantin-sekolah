@extends('layouts.app')

@section('title', 'Tambah Supplier')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-2xl">
    <h2 class="text-2xl font-bold mb-6">Tambah Supplier Baru</h2>

    <form action="{{ route('admin.supplier.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Nama Supplier</label>
            <input type="text" name="nama_supplier" class="w-full px-3 py-2 border rounded" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Alamat</label>
            <textarea name="alamat" class="w-full px-3 py-2 border rounded" rows="3"></textarea>
        </div>
        <div class="mb-6">
            <label class="block text-gray-700 mb-2">Kontak (Opsional)</label>
            <input type="text" name="kontak" class="w-full px-3 py-2 border rounded">
        </div>
        <div class="flex space-x-3">
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Simpan
            </button>
            <a href="{{ route('admin.supplier.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection