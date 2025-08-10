<div id="addPeriode" class="modal modal-md fade modal-periode" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-top">
        <div class="modal-content">
            <div class="modal-header">
                <span class="modal-title bold">Tambah Periode</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body font-size-12">
                <form class=" g-3 mt-2 font-size-12" action="/app/periode" method="POST">
                    @csrf
                        <div class="mb-2">
                            <label class="form-label mb-1" for="kode">Kode Periode</label>
                            <input type="text" placeholder="cth: 20241" class="font-size-12 form-control form-control-sm @error('kode') is-invalid @enderror" name="kode" maxlength="5" minlength="5" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required>
                            @error('kode')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="nama">Periode</label>
                            <input type="text" placeholder="cth: 2024/2025" class="font-size-12 form-control form-control-sm @error('nama') is-invalid @enderror" name="nama" maxlength="9" minlength="4" required>
                            @error('nama')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="semester">Semester</label>
                            <select name="semester" class="form-select form-select-sm @error('semester') is-invalid @enderror" required>
                                <option value="">-- Pilihan --</option>
                                    <option value="Ganjil" {{ (old('semester') === 'Ganjil') ? 'selected=selected' : '' }} > Ganjil </option>
                                    <option value="Genap" {{ (old('semester') === 'Genap') ? 'selected=selected' : '' }} > Genap </option>
                            </select>
                            @error('semester')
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
<div id="editPeriode" class="modal modal-md fade modal-periode-edit" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-top">
        <div class="modal-content">
            <div class="modal-header">
                <span id="modelHeading" class="modal-title bold">Edit Periode</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body font-size-12">
                <form id="form" class=" g-3 mt-2 font-size-12" action="" method="POST">
                    @csrf
                        <div class="mb-2">
                            <label class="form-label mb-1" for="kode_periode">Kode </label>
                            <input id="key" type="hidden" name="keyPeriode">
                            <input id="kode" value="{{ old('kode_periode') }}" placeholder="cth: 20231" type="text" class="font-size-12 form-control form-control-sm @error('kode_periode') is-invalid @enderror" name="kode_periode" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required>
                            @error('kode_periode')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="periode">Periode </label>
                            <input id="nama" value="{{ old('periode') }}" placeholder="2023/2024" type="text" maxlength="9" minlength="9" class="font-size-12 form-control form-control-sm @error('periode') is-invalid @enderror" name="periode" required>
                            @error('periode')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="semester">Semester</label>
                            <select id="semester" value="{{ old('semester') }}" name="semester" class="form-select form-select-sm @error('semester') is-invalid @enderror" required>
                                    <option value="">-- Pilihan --</option>
                                    <option value="Ganjil" {{ (old('semester') === 'Ganjil') ? 'selected=selected' : '' }} > Ganjil </option>
                                    <option value="Genap" {{ (old('semester') === 'Genap') ? 'selected=selected' : '' }} > Genap </option>
                            </select>
                            @error('semester')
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