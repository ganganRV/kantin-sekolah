<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KoperasiDatabaseSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        DB::table("users")->truncate();
        DB::table('detail_transaksi')->truncate();
        DB::table('transaksi')->truncate();
        DB::table('hutang')->truncate();
        DB::table('barang')->truncate();
        DB::table('supplier')->truncate();
        DB::table('karyawan')->truncate();

        $this->seedUsers();
        $this->seedKaryawan();
        $this->seedSupplier();
        $this->seedBarang();
        $this->seedTransaksi();
        $this->seedDetailTransaksi();
        $this->seedHutang();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    private function seedUsers()
    {
        DB::table('users')->insert([
            [
                'id_user' => 1,
                'nama' => 'admin kantin',
                'username' => 'admin',
                'password' => 'admin123',
                'role' => 'admin',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id_user' => 2,
                'nama' => 'kasir minuman',
                'username' => 'kasir1',
                'password' => 'kasir123',
                'role' => 'kasir1',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id_user' => 3,
                'nama' => 'kasir makanan',
                'username' => 'kasir2',
                'password' => 'kasir234',
                'role' => 'kasir2',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }

    private function seedKaryawan()
    {
        DB::table('karyawan')->insert([
            [
                'id_karyawan' => 1,
                'nama' => 'Budi Santoso',
                'jabatan' => 'Staff Administrasi',
                'kontak' => '081234567890',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id_karyawan' => 2,
                'nama' => 'Siti Aminah',
                'jabatan' => 'Staff Gudang',
                'kontak' => '085098765432',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }

    private function seedSupplier()
    {
        DB::table('supplier')->insert([
            [
                'id_supplier' => 1,
                'nama_supplier' => 'PT. Sinar Dunia',
                'alamat' => 'Jl. Merdeka No. 10',
                'kontak' => '021-123456',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id_supplier' => 2,
                'nama_supplier' => 'CV. Jaya Abadi',
                'alamat' => 'Jl. Sudirman Kav. 5',
                'kontak' => '022-987654',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }

    private function seedBarang()
    {
        DB::table('barang')->insert([
            [
                'id_barang' => 101,
                'id_supplier' => 1,
                'nama_barang' => 'Buku Tulis Sidu',
                'kategori' => 'Alat Tulis',
                'harga' => 5000,
                'stok' => 150,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id_barang' => 102,
                'id_supplier' => 2,
                'nama_barang' => 'Pensil 2B Faber',
                'kategori' => 'Alat Tulis',
                'harga' => 3500,
                'stok' => 200,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }

    private function seedTransaksi()
    {
        DB::table('transaksi')->insert([
            [
                'id_transaksi' => 1001,
                'id_kasir' => 2,
                'tanggal' => Carbon::yesterday(),
                'total' => 8500,
                'metode_pembayaran' => 'tunai',
                'created_at' => Carbon::yesterday(),
                'updated_at' => Carbon::yesterday(),
            ],
            [
                'id_transaksi' => 1002,
                'id_kasir' => 2,
                'tanggal' => Carbon::now(),
                'total' => 5000,
                'metode_pembayaran' => 'hutang',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }

    private function seedDetailTransaksi()
    {
        DB::table('detail_transaksi')->insert([
            [
                'id_detail' => 1,
                'id_transaksi' => 1001,
                'id_barang' => 101,
                'jumlah' => 1,
                'subtotal' => 5000,
                'created_at' => Carbon::yesterday(),
                'updated_at' => Carbon::yesterday(),
            ],
            [
                'id_detail' => 2,
                'id_transaksi' => 1001,
                'id_barang' => 102,
                'jumlah' => 1,
                'subtotal' => 3500,
                'created_at' => Carbon::yesterday(),
                'updated_at' => Carbon::yesterday(),
            ],
            [
                'id_detail' => 3,
                'id_transaksi' => 1002,
                'id_barang' => 101,
                'jumlah' => 1,
                'subtotal' => 5000,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }

    private function seedHutang()
    {
        DB::table('hutang')->insert([
            [
                'id_hutang' => 1,
                'nama_penghutang' => 'Budi Santoso',
                'total_hutang' => 5000,
                'tanggal' => Carbon::now()->toDateString(),
                'status' => 'belum_lunas',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
