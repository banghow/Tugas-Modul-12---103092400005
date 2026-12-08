<?php

namespace Tests\Feature;

use App\Models\Pegawai;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PegawaiTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_empty_state_when_no_employees_exist(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('PT. Rangga');
        $response->assertSee('Daftar Karyawan');
        $response->assertSee('Tambah');
        $response->assertSee('No data available.');
    }

    public function test_create_view_displays_employee_form(): void
    {
        $response = $this->get('/tambah');

        $response->assertStatus(200);
        $response->assertSee('Tambah Karyawan Baru');
        $response->assertSee('Nama Lengkap');
        $response->assertSee('Posisi / Jabatan');
        $response->assertSee('Gaji (IDR)');
        $response->assertSee('Project Manager');
        $response->assertSee('Simpan Data');
        $response->assertSee('Batal');
    }

    public function test_can_create_employee_and_display_on_home_page(): void
    {
        $response = $this->post('/tambah', [
            'nama' => 'Rangga',
            'posisi' => 'Project Manager',
            'gaji' => 50000000,
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHas('status', 'Data berhasil ditambahkan');

        $this->assertDatabaseHas('pegawais', [
            'nama' => 'Rangga',
            'posisi' => 'Project Manager',
            'gaji' => 50000000,
        ]);

        $homeResponse = $this->followRedirects($response);
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('Data berhasil ditambahkan');
        $homeResponse->assertSee('Rangga');
        $homeResponse->assertSee('Project Manager');
        $homeResponse->assertSee('Rp 50.000.000');
        $homeResponse->assertDontSee('No data available.');
    }

    public function test_validation_rejects_invalid_employee_input(): void
    {
        $response = $this->from('/tambah')->post('/tambah', [
            'nama' => '',
            'posisi' => '',
            'gaji' => -100,
        ]);

        $response->assertRedirect('/tambah');
        $response->assertSessionHasErrors(['nama', 'posisi', 'gaji']);
        $this->assertSame(0, Pegawai::count());
    }

    public function test_pegawai_model_configuration_matches_specification(): void
    {
        $model = new Pegawai;

        $this->assertSame('pegawais', $model->getTable());
        $this->assertSame('id', $model->getKeyName());
        $this->assertSame(['nama', 'posisi', 'gaji'], $model->getFillable());
    }
}
