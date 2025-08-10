<div class="modal modal-md fade modal-dosen-import" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-top">
        <div class="modal-content">
            <div class="modal-header">
                <span class="modal-title bold">Import Dosen</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body font-size-12">
                <a href="../../storage/download/Template-import-dosen.xls" type="button" class="btn btn-sm btn-danger mb-2 waves-effect waves-light font-size-12">Download Template [.xls]</a>
                <form class=" g-3 mt-2 font-size-12" action="/dosen/import" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="file" class="form-control form-control-sm" required>
                    <button class="btn btn-sm btn-success mt-2 waves-effect waves-light form-control font-size-12" type="submit" >Upload</button>
                </form>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div id="addDosen" class="modal modal-md fade modal-dosen-add" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-top">
        <div class="modal-content">
            <div class="modal-header">
                <span class="modal-title bold">Tambah Dosen</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body font-size-12">
                <form class=" g-3 mt-2 font-size-12" action="/app/dosen" method="POST">
                    @csrf

                        <div class="mb-2">
                            <label class="form-label mb-1" for="prodi">Program Studi</label>
                            <select name="prodi" class="form-select form-select-sm @error('prodi') is-invalid @enderror" required>
                                <option value="" >-- Pilihan --</option>
                                @foreach ( $prodi as $e )
                                    <option value="{{ $e->kd_prodi }}" {{ (old('prodi') === $e->kd_prodi) ? 'selected=selected' : '' }} > {{ $e->kd_prodi }} - {{ $e->nama_prodi }} </option>
                                @endforeach
                            </select>
                            @error('prodi')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="mb-2">
                            <label class="form-label mb-1" for="statusDosen">Status Dosen</label>
                            <select name="statusDosen" class="form-select form-select-sm @error('statusDosen') is-invalid @enderror" value="{{ old('statusDosen') }}" required>
                                <option value="" >-- Pilihan --</option>
                                <option value="Dosen Tetap" {{ ( old('statusDosen') === 'Dosen Tetap' ) ? 'selected=selected' : '' }}> Dosen Tetap </option>
                                <option value="Dosen Tidak Tetap" {{ ( old('statusDosen') ==='Dosen Tidak Tetap' ) ? 'selected=selected' : '' }}> Dosen Tidak Tetap </option>
                            </select>
                            @error('statusDosen')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="mb-2">
                            <label class="form-label mb-1" for="nidn">NIDN</label>
                            <input type="text" class="font-size-12 form-control form-control-sm @error('nidn') is-invalid @enderror" name="nidn" value="{{ old('nidn') }}" maxlength="20" >
                            @error('nidn')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="nama">Nama Dosen</label>
                            <input type="text" class="font-size-12 form-control form-control-sm @error('nama') is-invalid @enderror" name="nama" value="{{ old('nama') }}" required>
                            @error('nama')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="jenisKelamin">Jenis Kelamin</label>
                            <select name="jenisKelamin" class="form-select form-select-sm @error('jenisKelamin') is-invalid @enderror" value="{{ old('jenisKelamin') }}" required>
                                <option value="" >-- Pilihan --</option>
                                <option value="L" {{ ( old('jenisKelamin') === 'L' ) ? 'selected=selected' : '' }}> Laki-laki </option>
                                <option value="P" {{ ( old('jenisKelamin') === 'P' ) ? 'selected=selected' : '' }}> Perempuan </option>
                            </select>
                            @error('jenisKelamin')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="jabatan">Jabatan</label>
                            <input type="text" class="font-size-12 form-control form-control-sm @error('jabatan') is-invalid @enderror" name="jabatan" value="{{ old('jabatan') }}" required>
                            @error('jabatan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    <button class="btn btn-sm btn-success mt-2 waves-effect waves-light form-control font-size-12" type="submit" >Tambahkan</button>
                </form>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

{{-- EDIT --}}
<div id="editDosen" class="modal modal-md fade modal-dosen-edit" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-top">
        <div class="modal-content">
            <div class="modal-header">
                <span id="modelHeading" class="modal-title bold">Edit Dosen</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body font-size-12">
                <form id="form" class=" g-3 mt-2 font-size-12" action="" method="POST">
                    @csrf
                        <div class="mb-2">
                            <label class="form-label mb-1" for="prodi">Program Studi</label>
                            <input id="key" type="hidden" name="keyDosen">
                            <select id="prodi" value="{{ old('prodi') }}" name="prodi" class="form-select form-select-sm @error('prodi') is-invalid @enderror" required>
                                <option value="" >-- Pilihan --</option>
                                @foreach ( $prodi as $e )
                                    <option value="{{ $e->kd_prodi }}" {{ ( $e->kd_prodi === old('prodi') ) ? 'selected=selected' : '' }}> {{ $e->kd_prodi }} - {{ $e->nama_prodi }} </option>
                                @endforeach
                            </select>
                            @error('prodi')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="statusDosen">Status</label>
                            <select id="statusDosen" value="{{ old('statusDosen') }}" name="statusDosen" class="form-select form-select-sm @error('statusDosen') is-invalid @enderror" required>
                                    <option value="">-- Pilihan --</option>
                                    <option value="Dosen Tetap" {{ (old('statusDosen') === 'Dosen Tetap') ? 'selected=selected' : '' }} > Dosen Tetap </option>
                                    <option value="Dosen Tidak Tetap" {{ (old('statusDosen') === 'Dosen Tidak Tetap') ? 'selected=selected' : '' }} > Dosen Tidak Tetap </option>
                            </select>
                            @error('statusDosen')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="nidn">NIDN</label>
                            <input id="nidn" value="{{ old('nidn') }}" type="text" class="font-size-12 form-control form-control-sm @error('nidn') is-invalid @enderror" name="nidn">
                            @error('nidn')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="nama">Nama Dosen</label>
                            <input id="nama" value="{{ old('nama') }}" type="text" class="font-size-12 form-control form-control-sm @error('nama') is-invalid @enderror" name="nama" required>
                            @error('nama')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="jenisKelamin">Jenis Kelamin</label>
                            <select id="jenisKelamin" value="{{ old('jenisKelamin') }}" name="jenisKelamin" class="form-select form-select-sm @error('jenisKelamin') is-invalid @enderror" required>
                                    <option value="">-- Pilihan --</option>
                                    <option value="L" {{ (old('jenisKelamin') === 'L') ? 'selected=selected' : '' }} > Laki-laki </option>
                                    <option value="P" {{ (old('jenisKelamin') === 'P') ? 'selected=selected' : '' }} > Perempuan </option>
                            </select>
                            @error('jenisKelamin')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="jabatan">Jabatan</label>
                            <input id="jabatan" value="{{ old('jabatan') }}" type="text" class="font-size-12 form-control form-control-sm @error('jabatan') is-invalid @enderror" name="jabatan" required>
                            @error('jabatan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                                                
                    <button class="btn btn-sm btn-success mt-2 waves-effect waves-light form-control font-size-12" type="submit" >Simpan</button>
                </form>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>