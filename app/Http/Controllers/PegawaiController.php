<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    /**
     * Daftar pilihan posisi / jabatan yang tersedia pada form tambah pegawai.
     */
    private const POSITIONS = [
        'Project Manager',
        'Software Engineer',
        'Frontend Developer',
        'Backend Developer',
        'Fullstack Developer',
        'UI/UX Designer',
        'Data Analyst',
        'DevOps Engineer',
        'QA Engineer',
        'Staff Admin',
    ];

    /**
     * Menampilkan halaman utama beserta seluruh data pegawai dari database.
     */
    public function index()
    {
        $employees = Pegawai::orderBy('id', 'asc')->get();

        return view('home', ['employees' => $employees]);
    }

    /**
     * Memvalidasi input dan menyimpan data pegawai baru ke database.
     */
    public function create(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'posisi' => ['required', 'string', 'max:255'],
            'gaji' => ['required', 'integer', 'min:0'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'posisi.required' => 'Posisi / jabatan wajib dipilih.',
            'gaji.required' => 'Gaji wajib diisi.',
            'gaji.integer' => 'Gaji harus berupa angka bulat tanpa titik atau koma.',
            'gaji.min' => 'Gaji tidak boleh bernilai negatif.',
        ]);

        Pegawai::create($validated);

        return redirect()->route('home')->with('status', 'Data berhasil ditambahkan');
    }

    /**
     * Menampilkan halaman form untuk menambahkan data pegawai baru.
     */
    public function createView()
    {
        return view('create', ['positions' => self::POSITIONS]);
    }
}
