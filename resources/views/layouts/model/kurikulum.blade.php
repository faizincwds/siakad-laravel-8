
<div id="addKuri" class="modal modal-md fade modal-kurikulum-add" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-top">
        <div class="modal-content">
            <div class="modal-header">
                <span class="modal-title bold">Tambah Kurikulum</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body font-size-12">
                <form class=" g-3 mt-2 font-size-12" action="/app/kurikulum" method="POST">
                    @csrf

                        <div class="mb-2">
                            <label class="form-label mb-1" for="kode_kurikulum">Kode</label>
                            <input type="year" class="font-size-12 form-control form-control-sm @error('kode_kurikulum') is-invalid @enderror" name="kode_kurikulum" value="{{ old('kode_kurikulum') }}" maxlength="5" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required>
                            @error('kode_kurikulum')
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
                            <label class="form-label mb-1" for="nama_kurikulum">Keterangan</label>
                            <input type="text" class="font-size-12 form-control form-control-sm @error('nama_kurikulum') is-invalid @enderror" name="nama_kurikulum" value="{{ old('nama_kurikulum') }}" required>
                            @error('nama_kurikulum')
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
<div id="editKuri" class="modal modal-md fade modal-kurikulum-edit" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-top">
        <div class="modal-content">
            <div class="modal-header">
                <span id="modelHeading" class="modal-title bold">Edit Kurikulum</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body font-size-12">
                <form id="form" class=" g-3 mt-2 font-size-12" action="" method="POST">
                    @csrf
                    <input id="key" type="hidden" name="keyMk">

                    <div class="mb-2">
                            <label class="form-label mb-1" for="kode_kurikulum">Kode <small>(readonly)</small></label>
                            <input id="kode_kurikulum" type="text" class="font-size-12 form-control form-control-sm @error('kode_kurikulum') is-invalid @enderror" placeholder="Kode Kurikulum" name="kode_kurikulum" value="{{ old('kode_kurikulum') }}" maxlength="5" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" readonly required>
                            @error('kode_kurikulum')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                        <label class="form-label mb-1" for="prodi">Program Studi</label>
                            <select id='kode_prodi' value="{{ old('prodi') }}" name="kode_prodi" class="form-select form-select-sm @error('kode_prodi') is-invalid @enderror" required>
                                <option value="" >-- Pilihan --</option>
                                @foreach ( $filter->unique('kode_prodi') as $e )
                                    <option value="{{ $e->kode_prodi }}" {{ ( $e->kode_prodi == old('kode_prodi') ) ? 'selected=selected' : '' }}> {{ $e->kode_prodi }} - {{ $e->nama_prodi }} </option>
                                @endforeach
                            </select>
                            @error('prodi')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1" for="nama_kurikulum">Keterangan</label>
                            <input id="nama_kurikulum" type="text" class="font-size-12 form-control form-control-sm @error('nama_kurikulum') is-invalid @enderror" name="nama_kurikulum" value="{{ old('nama_kurikulum') }}" required>
                            @error('nama_kurikulum')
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
