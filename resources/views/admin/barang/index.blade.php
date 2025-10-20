@extends('layouts.app')

@section('title', 'Kelola Barang')

@section('content')
<div class="bg-white p-6 rounded shadow">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Daftar Barang</h2>
        <a href="{{ route('admin.barang.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            <i class="fas fa-plus"></i> Tambah Barang
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="py-2 px-4 border">No</th>
                    <th class="py-2 px-4 border">Nama Barang</th>
                    <th class="py-2 px-4 border">Kategori</th>
                    <th class="py-2 px-4 border">Harga</th>
                    <th class="py-2 px-4 border">Stok</th>
                    <th class="py-2 px-4 border">Supplier</th>
                    <th class="py-2 px-4 border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($barangs as $barang)
                <tr class="text-center hover:bg-gray-50">
                    <td class="py-2 px-4 border">{{ $loop->iteration }}</td>
                    <td class="py-2 px-4 border">{{ $barang->nama_barang }}</td>
                    <td class="py-2 px-4 border">{{ $barang->kategori }}</td>
                    <td class="py-2 px-4 border">Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                    <td class="py-2 px-4 border">{{ $barang->stok }}</td>
                    <td class="py-2 px-4 border">{{ $barang->supplier->nama_supplier ?? '-' }}</td>
                    <td class="py-2 px-4 border">
                        <a href="{{ route('admin.barang.edit', $barang->id_barang) }}" class="text-blue-600 hover:underline mr-3">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('admin.barang.destroy', $barang->id_barang) }}" method="POST" class="inline" onsubmit="return confirm('Hapus barang ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4">Belum ada data barang.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection