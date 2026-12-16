<?php

namespace Database\Seeders;

use App\Models\Wilayah;
use Illuminate\Database\Seeder;

class WilayahSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['Kota Banda Aceh','Aceh','Fasilitas Kesehatan',42,'fasilitas','Aktif',5.5483,95.3238],
            ['Kota Medan','Sumatera Utara','Fasilitas Kesehatan',118,'fasilitas','Aktif',3.5952,98.6722],
            ['Kota Padang','Sumatera Barat','Sekolah',86,'sekolah','Aktif',-0.9471,100.4172],
            ['Kota Palembang','Sumatera Selatan','Fasilitas Kesehatan',97,'fasilitas','Aktif',-2.9761,104.7754],
            ['Kota Bandar Lampung','Lampung','Titik Banjir',12,'titik','Perlu perhatian',-5.3971,105.2668],
            ['Kota Jakarta','DKI Jakarta','Titik Banjir',28,'titik','Perlu perhatian',-6.2088,106.8456],
            ['Kota Bandung','Jawa Barat','Sekolah',164,'sekolah','Aktif',-6.9175,107.6191],
            ['Kota Semarang','Jawa Tengah','Titik Banjir',18,'titik','Perlu perhatian',-6.9667,110.4167],
            ['Kota Yogyakarta','DI Yogyakarta','Sekolah',54,'sekolah','Aktif',-7.7956,110.3695],
            ['Kota Surabaya','Jawa Timur','Fasilitas Kesehatan',143,'fasilitas','Aktif',-7.2575,112.7521],
            ['Kota Denpasar','Bali','Sekolah',46,'sekolah','Aktif',-8.6705,115.2126],
            ['Kota Mataram','Nusa Tenggara Barat','Titik Banjir',7,'titik','Normal',-8.5833,116.1167],
            ['Kota Kupang','Nusa Tenggara Timur','Fasilitas Kesehatan',31,'fasilitas','Aktif',-10.1772,123.6070],
            ['Kota Pontianak','Kalimantan Barat','Titik Banjir',9,'titik','Normal',-0.0263,109.3425],
            ['Kota Banjarmasin','Kalimantan Selatan','Titik Banjir',14,'titik','Perlu perhatian',-3.3186,114.5944],
            ['Kota Samarinda','Kalimantan Timur','Fasilitas Kesehatan',38,'fasilitas','Aktif',-0.5022,117.1537],
            ['Kota Makassar','Sulawesi Selatan','Fasilitas Kesehatan',76,'fasilitas','Aktif',-5.1477,119.4327],
            ['Kota Manado','Sulawesi Utara','Sekolah',39,'sekolah','Aktif',1.4748,124.8421],
            ['Kota Ambon','Maluku','Fasilitas Kesehatan',24,'fasilitas','Aktif',-3.6954,128.1814],
            ['Kota Jayapura','Papua','Fasilitas Kesehatan',29,'fasilitas','Aktif',-2.5337,140.7181],
        ];
        foreach ($rows as [$nama,$provinsi,$kategori,$nilai,$satuan,$status,$lat,$lng]) {
            Wilayah::updateOrCreate(['nama'=>$nama], ['provinsi'=>$provinsi,'kategori'=>$kategori,'nilai'=>$nilai,'satuan'=>$satuan,'status'=>$status,'latitude'=>$lat,'longitude'=>$lng,'deskripsi'=>"Data contoh wilayah untuk keperluan demonstrasi dashboard GIS pemerintah."]);
        }
    }
}
