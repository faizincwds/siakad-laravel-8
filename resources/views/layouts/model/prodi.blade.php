<div id="addProdi" class="modal modal-md fade modal-prodi" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-top">
        <div class="modal-content">
            <div class="modal-header">
                <span class="modal-title bold">Tambah Program Studi</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body font-size-12">
                <form class=" g-3 mt-2 font-size-12" action="/app/prodi" method="POST">
                    @csrf
                        <div class="mb-2">
                            <label class="form-label mb-1" for="kode">Kode Program Studi</label>
                            <input type="text" value="{{ old('kode') }}" placeholder="cth: 1234" class="font-size-12 form-control form-control-sm @error('kode') is-invalid @enderror" name="kode" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required>
                            @error('kode')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror 
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="nama">Nama Program Studi</label>
                            <input type="text" value="{{ old('nama') }}" placeholder="cth: Informatika" class="font-size-12 form-control form-control-sm @error('nama') is-invalid @enderror" name="nama" required>
                            @error('nama')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="jenjang">Jenjang Studi</label>
                            <input type="text" value="{{ old('jenjang') }}" placeholder="cth: S1" class="font-size-12 form-control form-control-sm @error('jenjang') is-invalid @enderror" name="jenjang" required>
                            @error('jenjang')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="akreditasi">Akreditasi</label>
                            <input type="text" value="{{ old('akreditasi') }}" placeholder="cth: Unggul" class="font-size-12 form-control form-control-sm @error('akreditasi') is-invalid @enderror" name="akreditasi" required>
                            @error('akreditasi')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="kepala">Kepala Program Studi</label>
                            <input type="text" value="{{ old('kepala') }}" placeholder="Nama Kaprodi" class="font-size-12 form-control form-control-sm @error('kepala') is-invalid @enderror" name="kepala" required>
                            @error('kepala')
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
<div id="editProdi" class="modal modal-md fade modal-prodi-edit" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-top">
        <div class="modal-content">
            <div class="modal-header">
                <span id="modelHeading" class="modal-title bold">Edit Program Studi</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body font-size-12">
                <form id="form" class=" g-3 mt-2 font-size-12" action="" method="POST">
                    @csrf
                        <div class="mb-2">
                            <label class="form-label mb-1" for="kode_prodi">Kode Program Studi</label>
                            <input id="key" type="hidden" name="keyProdi">
                            <input id="kode" type="text" value="{{ old('kode_prodi') }}" class="font-size-12 form-control form-control-sm @error('kode_prodi') is-invalid @enderror" name="kode_prodi" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required>
                            @error('kode_prodi')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="nama_prodi">Nama Program Studi</label>
                            <input id="nama" type="text" value="{{ old('nama_prodi') }}" class="font-size-12 form-control form-control-sm @error('nama_prodi') is-invalid @enderror" name="nama_prodi" required>
                            @error('nama_prodi')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="jenjang_studi">Jenjang Studi</label>
                            <input id="jenjang" type="text" value="{{ old('jenajng_studi') }}" class="font-size-12 form-control form-control-sm @error('jenjang_studi') is-invalid @enderror" name="jenjang_studi" required>
                            @error('jenjang_studi')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="akre">Akreditasi</label>
                            <input id="akreditasi" type="text" value="{{ old('akre') }}" class="font-size-12 form-control form-control-sm @error('akre') is-invalid @enderror" name="akre" required>
                            @error('akre')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="kepala_prodi">Kepala Program Studi</label>
                            <input id="kepala" type="text" value="{{ old('kepala_prodi') }}" class="font-size-12 form-control form-control-sm @error('kepala_prodi') is-invalid @enderror" name="kepala_prodi" required>
                            @error('kepala_prodi')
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