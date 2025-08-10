<div id="modalKategori" class="modal modal-md fade modal-kategori" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-top">
        <div class="modal-content">
            <div class="modal-header">
                <span id="judul" class="modal-title bold">Tambah Kategori</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body font-size-12">
                <form class=" g-3 mt-2 font-size-12" action="/kategori" method="POST">
                    @csrf
                        <div class="mb-2">
                            <label class="form-label mb-1" for="nama_kategori">Kategori</label>
                            <input type="text" value="{{ old('nama_kategori') }}" placeholder="Cth: Pendidikan" class="font-size-12 form-control form-control-sm @error('nama_kategori') is-invalid @enderror" name="nama_kategori" required>
                            @error('nama_kategori')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    <button class="btn btn-sm btn-success mt-2 waves-effect waves-light form-control font-size-12" type="submit" >Tambahkan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="modalReferensi" class="modal modal-md fade modal-referensi" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-top">
        <div class="modal-content">
            <div class="modal-header">
                <span class="modal-title bold">Tambah Referensi</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body font-size-12">
                <form class=" g-3 mt-2 font-size-12" action="/referensi" method="POST">
                    @csrf
                        <div class="mb-2">
                            <label class="form-label mb-1" for="kode">Kategori</label>
                            <select value="{{ old('kode') }}" name="kode" class="form-select form-select-sm @error('kode') is-invalid @enderror" required>
                                    <option value="">-- Pilihan --</option>
                                    @foreach ( $kategori as $kat )
                                        <option value="{{ $kat->kd_kategori }}" {{ (old('kode') === $kat->kd_kategori) ? 'selected=selected' : '' }} > {{ $kat->kd_kategori }} </option>
                                    @endforeach
                            </select>
                            @error('kode')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="nama_referensi">Referensi</label>
                            <input type="text" value="{{ old('nama_referensi') }}" placeholder="Tulis sesuatu.." class="font-size-12 form-control form-control-sm @error('nama_referensi') is-invalid @enderror" name="nama_referensi" required>
                            @error('nama_referensi')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="kode_referensi">Value</label>
                            <input type="text" value="{{ old('kode_referensi') }}" placeholder="Tulis sesuatu.." class="font-size-12 form-control form-control-sm @error('kode_referensi') is-invalid @enderror" name="kode_referensi" required>
                            @error('kode_referensi')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    <button class="btn btn-sm btn-success mt-2 waves-effect waves-light form-control font-size-12" type="submit" >Tambahkan</button>
                </form>
            </div>
        </div>
    </div>
</div>
