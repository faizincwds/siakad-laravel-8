<div class="modal modal-sm fade modal-profil" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ganti Logo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                    <form action="/app/lembaga/{{ $lembaga->kd_lembaga ?? '' }}/upload" method="POST" enctype="multipart/form-data">
                        @csrf

                        <input type="file" class="form-control form-control-sm @error('file_gambar') is-invalid @enderror" name="file_gambar" required>
                        @error('file_gambar') 
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="text-center mt-3">
                            <button type="submit" name="uploadFile" class="btn btn-primary waves-effect waves-light">Simpan</button>
                        </div>
                    </form>               
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div class="modal modal-lg fade modal-lembaga" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-title">Edit Profil Badan Usaha</div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="row g-3 font-size-12" action="/app/lembaga/{{ $lembaga->kd_lembaga }}/update" method="POST">
                    @csrf

                    <div class="col-md-12 col-lg-4 mb-1">
                        <label class="form-label mb-1" for="lembaga">Nama Badan Usaha</label>
                        <input type="text" class="form-control form-control-sm @error('lembaga') is-invalid @enderror" name="lembaga" required value="{{ $lembaga->lembaga }}">
                        @error('lembaga') 
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-12 col-lg-4 mb-1">
                        <label class="form-label mb-1" for="pimpinan">Pimpinan Badan Usaha</label>
                        <input type="text" class="form-control form-control-sm @error('pimpinan') is-invalid @enderror" name="pimpinan" required value="{{ $lembaga->pimpinan }}">
                        @error('pimpinan') 
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-12 col-lg-4 mb-1">
                        <label class="form-label mb-1" for="tahun_berdiri">Tahun Pendirian</label>
                        <input type="text" class="form-control form-control-sm @error('tahun_berdiri') is-invalid @enderror" name="tahun_berdiri" maxlength="4" minlength="4"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required value="{{ $lembaga->tahun_berdiri }}">
                        @error('tahun_berdiri') 
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="col-md-12 col-lg-4 mb-1">
                        <label class="form-label mb-1" for="jenis">Bentuk Badan Usaha </label>
                        <select name="jenis" class="form-select form-select-sm @error('jenis') is-invalid @enderror" required>
                            <option value="">-- Pilihan --</option>
                            @foreach ( $jnsData as $row )
                                <option value="{{ $row->nama }}" {{ $row->nama == $lembaga->jenis_lembaga ? 'selected=selected' : '' }} > {{ $row->nama }} </option>
                            @endforeach
                        </select>
                        @error('jenis')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-12 col-lg-4 mb-1">
                        <label class="form-label mb-1" for="status">Status Badan Usaha</label>
                        <select name="status" class="form-select form-select-sm @error('status') is-invalid @enderror" required>
                            <option value="">-- Pilihan --</option>
                            @foreach ( $statusData as $row )
                                <option value="{{ $row->nama }}" {{ $row->nama == $lembaga->status_lembaga ? 'selected=selected' : '' }} > {{ $row->nama }} </option>
                            @endforeach
                        </select>
                        @error('status')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-12 col-lg-4 mb-1">
                        <label class="form-label mb-1" for="skala">Skala Usaha</label>
                        <select name="skala" class="form-select form-select-sm @error('skala') is-invalid @enderror" required value="{{ $lembaga->skala_lembaga }}">
                            <option value="">-- Pilihan --</option>
                             @foreach ( $sklData as $row )
                                <option value="{{ $row->nama }}" {{ $row->nama == $lembaga->skala_lembaga ? 'selected=selected' : '' }} > {{ $row->nama }} </option>
                            @endforeach
                        </select>
                        @error('skala')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="col-md-12 col-lg-4 mb-1">
                        <label class="form-label mb-1" for="telp">Telp. Kantor</label>
                        <input type="text" class="form-control form-control-sm @error('telp') is-invalid @enderror" name="telp" required value="{{ $lembaga->telp }}">
                        @error('telp')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-12 col-lg-4 mb-1">
                        <label class="form-label mb-1" for="email">Email Kantor</label>
                        <input type="email" class="form-control form-control-sm @error('email') is-invalid @enderror" name="email" required value="{{ $lembaga->email }}">
                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-12 col-lg-4 mb-1">
                        <label class="form-label mb-1" for="website">Website</label>
                        <input type="link" class="form-control form-control-sm @error('website') is-invalid @enderror" name="website" value="{{ $lembaga->website }}">
                        @error('website')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-12 col-lg-4 mb-1">
                        <label class="form-label mb-1" for="alamat">Alamat </label>
                        <input type="text" class="form-control form-control-sm @error('alamat') is-invalid @enderror" name="alamat" required value="{{ $lembaga->alamat }}">
                        @error('alamat')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-12 col-lg-4 mb-1">
                        <label class="form-label mb-1" for="kecamatan">Kecamatan</label>
                        <input type="text" class="form-control form-control-sm @error('kecamatan') is-invalid @enderror" name="kecamatan" required value="{{ $lembaga->kecamatan }}">
                        @error('kecamatan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-12 col-lg-4 mb-1">
                        <label class="form-label mb-1" for="kodepos">Kode POS</label>
                        <input type="text" class="form-control form-control-sm @error('kodepos') is-invalid @enderror" name="kodepos" maxlength="5" minlength="5" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required value="{{ $lembaga->kodepos }}">
                        @error('kodepos')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div> 


                    <div class="mb-3">
                        <button class="btn btn-success w-md waves-effect waves-light form-control" type="submit">Simpan Perubahan</button>
                    </div>

                </form>              
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

