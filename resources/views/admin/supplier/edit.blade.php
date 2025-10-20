@extends('layouts.app')

@section('title', 'Edit Supplier')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-2xl">
    <h2 class="text-2xl font-bold mb-6">Edit Supplier</h2>

    <form action="{{ route('admin.supplier.update', $supplier->id_supplier) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Nama Supplier</label>
            <input type="text" name="nama_supplier" value="{{ old('nama_supplier', $supplier->nama_supplier) }}" class="w-full px-3 py-2 border rounded" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Alamat</label>
            <textarea name="alamat" class="w-full px-3 py-2 border rounded" rows="3">{{ old('alamat', $supplier->alamat) }}</textarea>
        </div>
        <div class="mb-6">
            <label class="block text-gray-700 mb-2">Kontak (Opsional)</label>
            <input type="text" name="kontak" value="{{ old('kontak', $supplier->kontak) }}" class="w-full px-3 py-2 border rounded">
        </div>
        <div class="flex space-x-3">
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Perbarui
            </button>
            <a href="{{ route('admin.supplier.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection