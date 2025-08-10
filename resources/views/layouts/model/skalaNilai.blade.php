<div id="addSkala" class="modal modal-md fade modal-skala" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-top">
        <div class="modal-content">
            <div class="modal-header">
                <span class="modal-title bold">Tambah Skala Nilai</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body font-size-12">
                <form class=" g-3 mt-2 font-size-12" action="/app/skala" method="POST">
                    @csrf
                        <div class="mb-2">
                            <label class="form-label mb-1" for="min">Nilai Minimal</label>
                            <input type="text" value="{{ old('min') }}" placeholder="0" class="font-size-12 form-control form-control-sm @error('min') is-invalid @enderror" name="min" maxlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required>
                            @error('min')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="max">Nilai Maksimal</label>
                            <input type="text" value="{{ old('max') }}" placeholder="100" class="font-size-12 form-control form-control-sm @error('max') is-invalid @enderror" name="max" minlength="2" maxlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required>
                            @error('max')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="huruf">Nilai Huruf</label>
                            <select name="huruf" value="{{ old('huruf') }}" class="form-select form-select-sm @error('huruf') is-invalid @enderror" required>
                                <option value="" >-- Pilihan --</option>
                                    <option value="A" {{ (old('huruf') === 'A') ? 'selected=selected' : '' }} > A </option>
                                    <option value="A-" {{ (old('huruf') === 'A-') ? 'selected=selected' : '' }} > A- </option>
                                    <option value="B+" {{ (old('huruf') === 'B+') ? 'selected=selected' : '' }} > B+ </option>
                                    <option value="B" {{ (old('huruf') === 'B') ? 'selected=selected' : '' }} > B </option>
                                    <option value="B-" {{ (old('huruf') === 'B-') ? 'selected=selected' : '' }} > B </option>
                                    <option value="C+" {{ (old('huruf') === 'C+') ? 'selected=selected' : '' }} > C+ </option>
                                    <option value="C" {{ (old('huruf') === 'C') ? 'selected=selected' : '' }} > C </option>
                                    <option value="C-" {{ (old('huruf') === 'C-') ? 'selected=selected' : '' }} > C- </option>
                                    <option value="D" {{ (old('huruf') === 'D') ? 'selected=selected' : '' }} > D </option>
                                    <option value="E" {{ (old('huruf') === 'E') ? 'selected=selected' : '' }} > E </option>
                            </select>
                            @error('huruf')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="bobot">Nilai Bobot <i class="small"> (Gunakan Titik . cth: 3.00) </i></label>
                            <input type="text" value="{{ old('bobot') }}" placeholder="2.00" class="font-size-12 form-control form-control-sm @error('bobot') is-invalid @enderror" name="bobot" maxlength="4" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required>
                            @error('bobot')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="predikat">Predikat</label>
                            <input type="text" value="{{ old('predikat') }}" placeholder="Cth: Sangat Memuaskan" class="font-size-12 form-control form-control-sm @error('predikat') is-invalid @enderror" name="predikat" required>
                            @error('predikat')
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
<div id="editSkala" class="modal modal-md fade modal-prodi-edit" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-top">
        <div class="modal-content">
            <div class="modal-header">
                <span id="modelHeading" class="modal-title bold">Edit Skala Nilai</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body font-size-12">
                <form id="form" class=" g-3 mt-2 font-size-12" action="" method="POST">
                    @csrf
                        <div class="mb-2">
                            <label class="form-label mb-1" for="nilai_min">Nilai Minimal</label>
                            <input id="key" type="hidden" name="keySkala">
                            <input id="min" type="text" class="font-size-12 form-control form-control-sm @error('nilai_min') is-invalid @enderror" name="nilai_min" maxlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required>
                            @error('nilai_min')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="nilai_max">Nilai Maksimal</label>
                            <input id="max" type="text" class="font-size-12 form-control form-control-sm @error('nilai_max') is-invalid @enderror" name="nilai_max" minlength="2" maxlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required>
                            @error('nilai_max')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="nilai_huruf">Nilai Huruf</label>
                            <select id="huruf" value="{{ old('nilai_huruf') }}" name="nilai_huruf" class="form-select form-select-sm @error('nilai_huruf') is-invalid @enderror" required>
                                <option value="" >-- Pilihan --</option>
                                    <option value="" >-- Pilihan --</option>
                                    <option value="A" {{ (old('nilai_huruf') === 'A') ? 'selected=selected' : '' }} > A </option>
                                    <option value="A-" {{ (old('nilai_huruf') === 'A-') ? 'selected=selected' : '' }} > A- </option>
                                    <option value="B+" {{ (old('nilai_huruf') === 'B+') ? 'selected=selected' : '' }} > B+ </option>
                                    <option value="B" {{ (old('nilai_huruf') === 'B') ? 'selected=selected' : '' }} > B </option>
                                    <option value="B-" {{ (old('nilai_huruf') === 'B-') ? 'selected=selected' : '' }} > B </option>
                                    <option value="C+" {{ (old('nilai_huruf') === 'C+') ? 'selected=selected' : '' }} > C+ </option>
                                    <option value="C" {{ (old('nilai_huruf') === 'C') ? 'selected=selected' : '' }} > C </option>
                                    <option value="C-" {{ (old('nilai_huruf') === 'C-') ? 'selected=selected' : '' }} > C- </option>
                                    <option value="D" {{ (old('nilai_huruf') === 'D') ? 'selected=selected' : '' }} > D </option>
                                    <option value="E" {{ (old('nilai_huruf') === 'E') ? 'selected=selected' : '' }} > E </option>
                            </select>
                            @error('nilai_huruf')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="nilai_bobot">Nilai Bobot <i class="small"> (Gunakan Titik . cth: 3.00) </i></label>
                            <input id="bobot" type="text" placeholder="3.00" class="font-size-12 form-control form-control-sm @error('nilai_bobot') is-invalid @enderror" name="nilai_bobot" minlength="4" maxlength="4" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required>
                            @error('nilai_bobot')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="predikat">Predikat</label>
                            <input id="predikat" placeholder="Sangat Memuaskan" type="text" class="font-size-12 form-control form-control-sm @error('predikat') is-invalid @enderror" name="predikat" required>
                            @error('predikat')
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