@extends('layouts.app')

@section('title', 'Tambah Karyawan Baru - PT. Rangga')

@section('content')
    <div class="row justify-content-center mt-3">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Tambah Karyawan Baru</h5>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('pegawai.create') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input
                                type="text"
                                id="nama"
                                name="nama"
                                class="form-control @error('nama') is-invalid @enderror"
                                placeholder="Ex: Rangga Oldroda"
                                value="{{ old('nama') }}"
                                required
                            >
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="posisi" class="form-label">Posisi / Jabatan</label>
                            <select
                                id="posisi"
                                name="posisi"
                                class="form-select @error('posisi') is-invalid @enderror"
                                required
                            >
                                <option value="" disabled {{ old('posisi') ? '' : 'selected' }}>Pilih Posisi</option>
                                @foreach ($positions as $position)
                                    <option value="{{ $position }}" {{ old('posisi') === $position ? 'selected' : '' }}>
                                        {{ $position }}
                                    </option>
                                @endforeach
                            </select>
                            @error('posisi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="gaji" class="form-label">Gaji (IDR)</label>
                            <div class="input-group has-validation">
                                <span class="input-group-text">Rp</span>
                                <input
                                    type="number"
                                    id="gaji"
                                    name="gaji"
                                    class="form-control @error('gaji') is-invalid @enderror"
                                    placeholder="Ex: 5000000"
                                    value="{{ old('gaji') }}"
                                    min="0"
                                    step="1"
                                    required
                                >
                                @error('gaji')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-text">Masukkan angka saja tanpa titik atau koma.</div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('home') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
