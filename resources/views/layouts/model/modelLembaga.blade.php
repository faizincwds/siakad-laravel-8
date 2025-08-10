<div id="modalLembaga" class="modal modal-lg fade modal-lembaga-add" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <span class="modal-title bold">Edit Perguruan Tinggi</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body font-size-12">
                <form id="form" class="g-3 mt-2 font-size-12" action="" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-12 col-lg-4 mb-3">
                            <label class="form-label mb-1" for="kd_lembaga">Kode PT</label>
                            <input type="text" placeholder="Kode PT" class="font-size-12 form-control form-control-sm @error('kd_lembaga') is-invalid @enderror" name="kd_lembaga" minlength="4" maxlength="11" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required value="{{ $lembaga->kd_lembaga ?? old('kd_lembaga') }}">
                            @error('kd_lembaga')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="col-md-12 col-lg-4 mb-3">
                            <label class="form-label mb-1" for="nama_lembaga">Nama Perguruan Tinggi</label>
                            <input type="text" placeholder="Nama PT" class="font-size-12 form-control form-control-sm @error('lembaga') is-invalid @enderror" name="nama_lembaga" required value="{{ $lembaga->nama_lembaga ?? old('nama_lembaga') }}">
                            @error('nama_lembaga')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="col-md-12 col-lg-4 mb-3">
                            <label class="form-label mb-1" for="telepon">Telepon</label>
                            <input type="text" placeholder="Cth: (000) 000 000 000" class="font-size-12 form-control form-control-sm @error('telepon') is-invalid @enderror" name="telepon" value="{{ $lembaga->telepon ?? old('telepon') }}">
                            @error('telepon')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        
                        
                    </div>
                    <div class="row">
                        <div class="col-md-12 col-lg-4 mb-3">
                            <label class="form-label mb-1" for="faximile">Faximile</label>
                            <input type="text" placeholder="Cth: (000) 000 000 000" class="font-size-12 form-control form-control-sm @error('faximile') is-invalid @enderror" name="faximile" value="{{ $lembaga->faximile ?? old('faximile') }}">
                            @error('faximile')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="col-md-12 col-lg-4 mb-3">
                            <label class="form-label mb-1" for="email">Email</label>
                            <input type="email" placeholder="Cth: contoh@domain.com" class="font-size-12 form-control form-control-sm @error('email') is-invalid @enderror" name="email" required value="{{ $lembaga->email ?? old('email') }}">
                            @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="col-md-12 col-lg-4 mb-3">
                            <label class="form-label mb-1" for="website">Website</label>
                            <input type="link" placeholder="Cth: namadomain.com" class="font-size-12 form-control form-control-sm @error('website') is-invalid @enderror" name="website" required value="{{ $lembaga->website ?? old('website') }}">
                            @error('website')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                    <div class="row">
                    </div>
                    <div class="row">
                        <div class="col-md-12 col-lg-4 mb-3">
                            <label class="form-label mb-1" for="jalan">Jalan </label>
                            <input type="text" placeholder="Nama jalan" class="font-size-12 form-control form-control-sm @error('jalan') is-invalid @enderror" name="jalan" value="{{ $lembaga->jalan ?? old('jalan') }}">
                            @error('jalan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="col-md-12 col-lg-4 mb-3">
                            <label class="form-label mb-1" for="dusun">Dusun</label>
                            <input type="text" placeholder="Nama dusun" class="font-size-12 form-control form-control-sm @error('dusun') is-invalid @enderror" name="dusun" value="{{ $lembaga->dusun ?? old('dusun') }}">
                            @error('dusun')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="col-md-12 col-lg-4 mb-3">
                            <label class="form-label mb-1" for="rt_rw">RT/RW</label>
                            <input type="text" placeholder="Cth: RT01/RW01" class="font-size-12 form-control form-control-sm @error('rt_rw') is-invalid @enderror" name="rt_rw" value="{{ $lembaga->rt_rw ?? old('rt_rw') }}">
                            @error('rt_rw')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        
                        <div class="col-md-12 col-lg-4 mb-3">
                            <label class="form-label mb-1" for="kelurahan">Kelurahan</label>
                            <input type="text" placeholder="Nama kelurahan" class="font-size-12 form-control form-control-sm @error('kelurahan') is-invalid @enderror" name="kelurahan" value="{{ $lembaga->kelurahan ?? old('kelurahan') }}">
                            @error('kelurahan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        
                        <div class="col-md-12 col-lg-4 mb-3">
                            <label class="form-label mb-1" for="kota">Kota</label>
                            <input type="text" placeholder="Nama kota" class="font-size-12 form-control form-control-sm @error('kota') is-invalid @enderror" name="kota" value="{{ $lembaga->kota ?? old('kota') }}">
                            @error('kota')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="col-md-12 col-lg-4 mb-3">
                            <label class="form-label mb-1" for="kode_pos">Kode POS</label>
                            <input type="text" placeholder="Cth: 54321" class="font-size-12 form-control form-control-sm @error('kode_pos') is-invalid @enderror" name="kode_pos" maxlength="5" minlength="5" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" value="{{ $lembaga->kode_pos ?? old('kode_pos') }}">
                            @error('kode_pos')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <input id="tombol" class="btn btn-success btn-sm w-md waves-effect waves-light form-control mt-2" type="submit">
                    </div>

                </form>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
