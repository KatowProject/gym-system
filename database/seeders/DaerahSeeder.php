<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Provinsi;
use App\Models\Kabupaten;
use App\Models\Kecamatan;

class DaerahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Provinsi
        $jawaBarat = Provinsi::create(['nama_provinsi' => 'Jawa Barat']);
        $jawaTengah = Provinsi::create(['nama_provinsi' => 'Jawa Tengah']);
        $jawaTimur = Provinsi::create(['nama_provinsi' => 'Jawa Timur']);
        $dki = Provinsi::create(['nama_provinsi' => 'DKI Jakarta']);
        $banten = Provinsi::create(['nama_provinsi' => 'Banten']);

        // Kabupaten/Kota Jawa Barat
        $bandung = Kabupaten::create(['provinsi_id' => $jawaBarat->id, 'nama_kabupaten' => 'Kota Bandung']);
        $kotaBandung = Kabupaten::create(['provinsi_id' => $jawaBarat->id, 'nama_kabupaten' => 'Kabupaten Bandung']);
        $bekasi = Kabupaten::create(['provinsi_id' => $jawaBarat->id, 'nama_kabupaten' => 'Kota Bekasi']);
        $bogor = Kabupaten::create(['provinsi_id' => $jawaBarat->id, 'nama_kabupaten' => 'Kota Bogor']);
        $depok = Kabupaten::create(['provinsi_id' => $jawaBarat->id, 'nama_kabupaten' => 'Kota Depok']);
        $cimahi = Kabupaten::create(['provinsi_id' => $jawaBarat->id, 'nama_kabupaten' => 'Kota Cimahi']);

        // Kabupaten/Kota Jawa Tengah
        $semarang = Kabupaten::create(['provinsi_id' => $jawaTengah->id, 'nama_kabupaten' => 'Kota Semarang']);
        $solo = Kabupaten::create(['provinsi_id' => $jawaTengah->id, 'nama_kabupaten' => 'Kota Surakarta']);
        $jogja = Kabupaten::create(['provinsi_id' => $jawaTengah->id, 'nama_kabupaten' => 'Kota Yogyakarta']);

        // Kabupaten/Kota Jawa Timur
        $surabaya = Kabupaten::create(['provinsi_id' => $jawaTimur->id, 'nama_kabupaten' => 'Kota Surabaya']);
        $malang = Kabupaten::create(['provinsi_id' => $jawaTimur->id, 'nama_kabupaten' => 'Kota Malang']);
        $sidoarjo = Kabupaten::create(['provinsi_id' => $jawaTimur->id, 'nama_kabupaten' => 'Kabupaten Sidoarjo']);

        // Kabupaten/Kota DKI Jakarta
        $jaksel = Kabupaten::create(['provinsi_id' => $dki->id, 'nama_kabupaten' => 'Jakarta Selatan']);
        $jakut = Kabupaten::create(['provinsi_id' => $dki->id, 'nama_kabupaten' => 'Jakarta Utara']);
        $jakbar = Kabupaten::create(['provinsi_id' => $dki->id, 'nama_kabupaten' => 'Jakarta Barat']);
        $jaktim = Kabupaten::create(['provinsi_id' => $dki->id, 'nama_kabupaten' => 'Jakarta Timur']);
        $jakpus = Kabupaten::create(['provinsi_id' => $dki->id, 'nama_kabupaten' => 'Jakarta Pusat']);

        // Kabupaten/Kota Banten
        $tangerang = Kabupaten::create(['provinsi_id' => $banten->id, 'nama_kabupaten' => 'Kota Tangerang']);
        $tangsel = Kabupaten::create(['provinsi_id' => $banten->id, 'nama_kabupaten' => 'Kota Tangerang Selatan']);
        $serang = Kabupaten::create(['provinsi_id' => $banten->id, 'nama_kabupaten' => 'Kota Serang']);

        // Kecamatan Kota Bandung
        Kecamatan::create(['kabupaten_id' => $bandung->id, 'nama_kecamatan' => 'Coblong']);
        Kecamatan::create(['kabupaten_id' => $bandung->id, 'nama_kecamatan' => 'Bandung Wetan']);
        Kecamatan::create(['kabupaten_id' => $bandung->id, 'nama_kecamatan' => 'Cibeunying Kidul']);
        Kecamatan::create(['kabupaten_id' => $bandung->id, 'nama_kecamatan' => 'Sukajadi']);
        Kecamatan::create(['kabupaten_id' => $bandung->id, 'nama_kecamatan' => 'Cidadap']);

        // Kecamatan Kabupaten Bandung
        Kecamatan::create(['kabupaten_id' => $kotaBandung->id, 'nama_kecamatan' => 'Cileunyi']);
        Kecamatan::create(['kabupaten_id' => $kotaBandung->id, 'nama_kecamatan' => 'Baleendah']);
        Kecamatan::create(['kabupaten_id' => $kotaBandung->id, 'nama_kecamatan' => 'Soreang']);

        // Kecamatan Kota Bekasi
        Kecamatan::create(['kabupaten_id' => $bekasi->id, 'nama_kecamatan' => 'Bekasi Selatan']);
        Kecamatan::create(['kabupaten_id' => $bekasi->id, 'nama_kecamatan' => 'Bekasi Utara']);
        Kecamatan::create(['kabupaten_id' => $bekasi->id, 'nama_kecamatan' => 'Bekasi Barat']);
        Kecamatan::create(['kabupaten_id' => $bekasi->id, 'nama_kecamatan' => 'Bekasi Timur']);

        // Kecamatan Kota Bogor
        Kecamatan::create(['kabupaten_id' => $bogor->id, 'nama_kecamatan' => 'Bogor Selatan']);
        Kecamatan::create(['kabupaten_id' => $bogor->id, 'nama_kecamatan' => 'Bogor Utara']);
        Kecamatan::create(['kabupaten_id' => $bogor->id, 'nama_kecamatan' => 'Bogor Tengah']);

        // Kecamatan Kota Depok
        Kecamatan::create(['kabupaten_id' => $depok->id, 'nama_kecamatan' => 'Beji']);
        Kecamatan::create(['kabupaten_id' => $depok->id, 'nama_kecamatan' => 'Sukmajaya']);
        Kecamatan::create(['kabupaten_id' => $depok->id, 'nama_kecamatan' => 'Pancoran Mas']);

        // Kecamatan Jakarta Selatan
        Kecamatan::create(['kabupaten_id' => $jaksel->id, 'nama_kecamatan' => 'Kebayoran Baru']);
        Kecamatan::create(['kabupaten_id' => $jaksel->id, 'nama_kecamatan' => 'Cilandak']);
        Kecamatan::create(['kabupaten_id' => $jaksel->id, 'nama_kecamatan' => 'Tebet']);
        Kecamatan::create(['kabupaten_id' => $jaksel->id, 'nama_kecamatan' => 'Pancoran']);

        // Kecamatan Jakarta Pusat
        Kecamatan::create(['kabupaten_id' => $jakpus->id, 'nama_kecamatan' => 'Tanah Abang']);
        Kecamatan::create(['kabupaten_id' => $jakpus->id, 'nama_kecamatan' => 'Menteng']);
        Kecamatan::create(['kabupaten_id' => $jakpus->id, 'nama_kecamatan' => 'Gambir']);

        // Kecamatan Kota Surabaya
        Kecamatan::create(['kabupaten_id' => $surabaya->id, 'nama_kecamatan' => 'Gubeng']);
        Kecamatan::create(['kabupaten_id' => $surabaya->id, 'nama_kecamatan' => 'Tegalsari']);
        Kecamatan::create(['kabupaten_id' => $surabaya->id, 'nama_kecamatan' => 'Genteng']);

        // Kecamatan Kota Tangerang
        Kecamatan::create(['kabupaten_id' => $tangerang->id, 'nama_kecamatan' => 'Batuceper']);
        Kecamatan::create(['kabupaten_id' => $tangerang->id, 'nama_kecamatan' => 'Cipondoh']);
        Kecamatan::create(['kabupaten_id' => $tangerang->id, 'nama_kecamatan' => 'Karawaci']);

        // Kecamatan Tangerang Selatan
        Kecamatan::create(['kabupaten_id' => $tangsel->id, 'nama_kecamatan' => 'Serpong']);
        Kecamatan::create(['kabupaten_id' => $tangsel->id, 'nama_kecamatan' => 'Pondok Aren']);
        Kecamatan::create(['kabupaten_id' => $tangsel->id, 'nama_kecamatan' => 'Ciputat']);
    }
}
