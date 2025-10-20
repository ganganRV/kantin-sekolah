@extends('layouts.app')

@section('title', 'Edit Karyawan')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-2xl">
    <h2 class="text-2xl font-bold mb-6">Edit Karyawan</h2>

    <form action="{{ route('admin.karyawan.update', $karyawan->id_karyawan) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Nama Lengkap</label>
            <input type="text" name="nama" value="{{ old('nama', $karyawan->nama) }}" class="w-full px-3 py-2 border rounded" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Jabatan</label>
            <input type="text" name="jabatan" value="{{ old('jabatan', $karyawan->jabatan) }}" class="w-full px-3 py-2 border rounded" required>
        </div>
        <div class="mb-6">
            <label class="block text-gray-700 mb-2">Kontak (Opsional)</label>
            <input type="text" name="kontak" value="{{ old('kontak', $karyawan->kontak) }}" class="w-full px-3 py-2 border rounded">
        </div>
        <div class="flex space-x-3">
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Perbarui
            </button>
            <a href="{{ route('admin.karyawan.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection