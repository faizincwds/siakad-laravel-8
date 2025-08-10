<div id="importMk" class="modal modal-md fade modal-makul-import" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-top">
        <div class="modal-content">
            <div class="modal-header">
                <span class="modal-title bold">Import Mata Kuliah</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body font-size-12">
                <a href="../../storage/download/Template-import-mata-kuliah.xlsx" type="button" class="btn btn-sm btn-danger mb-2 waves-effect waves-light font-size-12">Download Template [.xls]</a>
                <form class=" g-3 mt-2 font-size-12" action="/makul/import" method="POST" enctype="multipart/form-data">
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

<div id="addMk" class="modal modal-md fade modal-makul-add" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-top">
        <div class="modal-content">
            <div class="modal-header">
                <span class="modal-title bold">Tambah Mata Kuliah</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body font-size-12">
                <form class=" g-3 mt-2 font-size-12" action="/app/matakuliah" method="POST">
                    @csrf

                        <div class="mb-2">
                            <label class="form-label mb-1" for="kurikulum">Kurikulum</label>
                            <select name="kurikulum" class="form-select form-select-sm @error('kurikulum') is-invalid @enderror" required>
                                <option value="" >-- Pilihan --</option>
                                @foreach ( $filter->unique('kode_kurikulum') as $e )
                                    <option value="{{ $e->kode_kurikulum }}" {{ (old('kurikulum') === $e->kode_kurikulum) ? 'selected=selected' : '' }} > {{ $e->nama_kurikulum }} </option>
                                @endforeach
                            </select>
                            @error('kurikulum')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="mb-2">
                            <label class="form-label mb-1" for="prodi">Program Studi</label>
                            <select name="prodi" class="form-select form-select-sm @error('prodi') is-invalid @enderror" required>
                                <option value="" >-- Pilihan --</option>
                                @foreach ( $filter->unique('kode_prodi') as $e )
                                    <option value="{{ $e->kode_prodi }}" {{ (old('prodi') === $e->kode_prodi) ? 'selected=selected' : '' }} > {{ $e->kode_prodi }} - {{ $e->nama_prodi }} </option>
                                @endforeach
                            </select>
                            @error('prodi')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="mb-2">
                            <label class="form-label mb-1" for="kode_mk">Kode Mata Kuliah</label>
                            <input type="text" class="font-size-12 form-control form-control-sm @error('kode_mk') is-invalid @enderror" name="kode_mk" value="{{ old('kode_mk') }}" maxlength="20" required>
                            @error('kode_mk')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="nama">Nama Mata Kuliah</label>
                            <input type="text" class="font-size-12 form-control form-control-sm @error('nama') is-invalid @enderror" name="nama" value="{{ old('nama') }}" required>
                            @error('nama')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="sks">SKS</label>
                            <input type="text" class="font-size-12 form-control form-control-sm @error('sks') is-invalid @enderror" name="sks" value="{{ old('sks') }}" maxlength="1" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required>
                            @error('sks')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="semester">Semester</label>
                            <input type="text" class="font-size-12 form-control form-control-sm @error('semester') is-invalid @enderror" name="semester" value="{{ old('semester') }}" maxlength="1"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required>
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
<div id="editMakul" class="modal modal-md fade modal-makul-edit" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-top">
        <div class="modal-content">
            <div class="modal-header">
                <span id="modelHeading" class="modal-title bold">Edit Mata Kuliah</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body font-size-12">
                <form id="form" class=" g-3 mt-2 font-size-12" action="" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label mb-1" for="kurikulum">Kurikulum</label>
                        <input id="key" type="hidden" name="keyMk">

                        <select id='kurikulum' value="{{ old('kurikulum') }}" name="kurikulum" class="form-select form-select-sm @error('kurikulum') is-invalid @enderror" required>
                            <option value="" >-- Pilihan --</option>
                            @foreach ( $filter->unique('kode_kurikulum') as $e )
                                <option value="{{ $e->kode_kurikulum }}" {{ ( $e->kode_kurikulum == old('kurikulum') ) ? 'selected=selected' : '' }}> {{ $e->nama_kurikulum }} </option>
                            @endforeach
                        </select>
                        @error('kurikulum')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label mb-1" for="prodi">Program Studi</label>
                        <select id='prodi' value="{{ old('prodi') }}" name="prodi" class="form-select form-select-sm @error('prodi') is-invalid @enderror" required>
                            <option value="" >-- Pilihan --</option>
                            @foreach ( $filter->unique('kode_prodi') as $e )
                                <option value="{{ $e->kode_prodi }}" {{ ( $e->kode_prodi == old('prodi') ) ? 'selected=selected' : '' }}> {{ $e->kode_prodi }} - {{ $e->nama_prodi }} </option>
                            @endforeach
                        </select>
                        @error('prodi')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="kode_mk">Kode Mata Kuliah</label>
                            <input id="kode_mk" type="text" value="{{ old('kode_mk') }}" class="font-size-12 form-control form-control-sm @error('kode_mk') is-invalid @enderror" name="kode_mk" required>
                            @error('kode_mk')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="nama">Nama Mata Kuliah</label>
                            <input id="nama" type="text" value="{{ old('nama') }}" class="font-size-12 form-control form-control-sm @error('nama') is-invalid @enderror" name="nama" required>
                            @error('nama')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="sks">SKS</label>
                            <input id="sks" type="text" value="{{ old('sks') }}" class="font-size-12 form-control form-control-sm @error('sks') is-invalid @enderror" name="sks" maxlength="2" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required>
                            @error('sks')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="semester">Semester</label>
                            <input id="semester" type="text" value="{{ old('semester') }}" class="font-size-12 form-control form-control-sm @error('semester') is-invalid @enderror" name="semester" maxlength="1" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required>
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
