<?php

namespace Database\Seeders;

use App\Models\Kurir;
use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\User;
use App\Models\ZonaOngkir;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin LaundryKu',
            'email' => 'admin@laundryku.test',
            'password' => Hash::make('password'),
        ]);

        $layanan = collect([
            ['Cuci Kering', 5000, 2],
            ['Cuci Setrika', 7000, 3],
            ['Setrika Saja', 4000, 1],
            ['Express (6 jam)', 12000, 1],
        ])->map(fn ($l) => Layanan::create([
            'nama_layanan' => $l[0], 'harga_per_kg' => $l[1], 'durasi_hari' => $l[2],
        ]));

        $pelanggan = collect([
            ['Siti Rahma', '081234567801', 'Jl. Melati No. 12, Depok'],
            ['Budi Santoso', '081234567802', 'Jl. Kenanga No. 5, Depok'],
            ['Ayu Lestari', '081234567803', 'Perumahan Griya Asri Blok C3'],
            ['Dimas Pratama', '081234567804', 'Kos Mawar, Jl. Margonda'],
            ['Nur Aini', '081234567805', 'Jl. Anggrek No. 20, Bogor'],
        ])->map(fn ($p) => Pelanggan::create([
            'nama' => $p[0], 'no_hp' => $p[1], 'alamat' => $p[2],
        ]));

        $zona = collect([
            ['Dalam kampus', 3000],
            ['Radius 3 km', 8000],
            ['Radius 5 km', 12000],
        ])->map(fn ($z) => ZonaOngkir::create(['nama_zona' => $z[0], 'tarif' => $z[1]]));

        $kurir = collect([
            ['Andi Saputra', '081300000001', 'B 3456 XYZ'],
            ['Rina Marlina', '081300000002', 'B 6789 ABC'],
            ['Joko Susilo', '081300000003', 'B 1122 DEF'],
        ])->map(fn ($k) => Kurir::create(['nama' => $k[0], 'no_hp' => $k[1], 'plat_kendaraan' => $k[2], 'aktif' => true]));

        // indeks pesanan => [jenis pengiriman => status pengiriman]
        $kirim = [
            2 => ['antar' => 'dijadwalkan'],
            3 => ['jemput' => 'selesai', 'antar' => 'dijadwalkan'],
            4 => ['jemput' => 'dalam_perjalanan', 'antar' => 'dijadwalkan'],
        ];

        // [indeks pelanggan, berapa hari lalu, status, [[indeks layanan, kg], ...]]
        $data = [
            [0, 6, 'diambil',  [[1, 3.5]]],
            [1, 4, 'diambil',  [[0, 4], [2, 1.5]]],
            [2, 2, 'selesai',  [[1, 5]]],
            [3, 1, 'diproses', [[3, 2]]],
            [4, 0, 'diterima', [[0, 6]]],
        ];

        foreach ($data as $i => [$p, $hari, $status, $items]) {
            $masuk = now()->subDays($hari);
            $pesanan = Pesanan::create([
                'kode_pesanan' => 'LD-'.$masuk->format('ymd').'-S'.($i + 1),
                'pelanggan_id' => $pelanggan[$p]->id,
                'tanggal_masuk' => $masuk->toDateString(),
                'estimasi_selesai' => $masuk->copy()->addDays($layanan[$items[0][0]]->durasi_hari)->toDateString(),
                'status' => $status,
                'total' => 0,
            ]);

            $total = 0;
            foreach ($items as [$l, $kg]) {
                $harga = $layanan[$l]->harga_per_kg;
                $sub = (int) round($harga * $kg);
                $pesanan->detail()->create([
                    'layanan_id' => $layanan[$l]->id,
                    'berat_kg' => $kg,
                    'harga_satuan' => $harga,
                    'subtotal' => $sub,
                ]);
                $total += $sub;
            }
            foreach ($kirim[$i] ?? [] as $jenis => $statusKirim) {
                $z = $zona[$i % 3];
                $pesanan->pengiriman()->create([
                    'kurir_id' => $kurir[$i % 3]->id,
                    'zona_id' => $z->id,
                    'jenis' => $jenis,
                    'alamat' => $pelanggan[$p]->alamat,
                    'jadwal' => $jenis === 'jemput' ? $pesanan->tanggal_masuk : $pesanan->estimasi_selesai,
                    'ongkir' => $z->tarif,
                    'status' => $statusKirim,
                ]);
                $total += $z->tarif;
            }

            $pesanan->update(['total' => $total]);
        }
    }
}
