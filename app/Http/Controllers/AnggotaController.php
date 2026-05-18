<?php

namespace App\Http\Controllers;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggota_list = [
            ['id'=>1,'kode'=>'AGT-001','nama'=>'Budi','email'=>'budi@email.com','telepon'=>'081','alamat'=>'Jakarta','status'=>'Aktif'],
            ['id'=>2,'kode'=>'AGT-002','nama'=>'Siti','email'=>'siti@email.com','telepon'=>'082','alamat'=>'Bandung','status'=>'Aktif'],
            ['id'=>3,'kode'=>'AGT-003','nama'=>'Andi','email'=>'andi@email.com','telepon'=>'083','alamat'=>'Surabaya','status'=>'Nonaktif'],
            ['id'=>4,'kode'=>'AGT-004','nama'=>'Rina','email'=>'rina@email.com','telepon'=>'084','alamat'=>'Jogja','status'=>'Aktif'],
            ['id'=>5,'kode'=>'AGT-005','nama'=>'Dedi','email'=>'dedi@email.com','telepon'=>'085','alamat'=>'Semarang','status'=>'Aktif'],
        ];

        return view('anggota.index', compact('anggota_list'));
    }

    public function show($id)
    {
        $anggota_list = [
            ['id'=>1,'kode'=>'AGT-001','nama'=>'Budi','email'=>'budi@email.com','telepon'=>'081','alamat'=>'Jakarta','status'=>'Aktif'],
            ['id'=>2,'kode'=>'AGT-002','nama'=>'Siti','email'=>'siti@email.com','telepon'=>'082','alamat'=>'Bandung','status'=>'Aktif'],
            ['id'=>3,'kode'=>'AGT-003','nama'=>'Andi','email'=>'andi@email.com','telepon'=>'083','alamat'=>'Surabaya','status'=>'Nonaktif'],
            ['id'=>4,'kode'=>'AGT-004','nama'=>'Rina','email'=>'rina@email.com','telepon'=>'084','alamat'=>'Jogja','status'=>'Aktif'],
            ['id'=>5,'kode'=>'AGT-005','nama'=>'Dedi','email'=>'dedi@email.com','telepon'=>'085','alamat'=>'Semarang','status'=>'Aktif'],
        ];

        if (!isset($anggota_list[$id-1])) abort(404);

        $anggota = $anggota_list[$id-1];

        return view('anggota.show', compact('anggota'));
    }
}