<div id="addAdmin" class="modal modal-md fade modal-app" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <span class="modal-title">Tambah Administrator</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                    <form class="font-size-11" action="/app/user/add" method="POST">
                        @csrf

                        <div class="mb-1">
                            <label class="form-label mb-1" for="nama">Nama Lengkap</label>
                            <input type="text" class="font-size-11 form-control form-control-sm @error('nama') is-invalid @enderror" value="{{ old('nama') }}" name="nama" required>
                            @error('nama') 
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-1">
                            <label class="form-label mb-1" for="email">Email Aktif</label>
                            <input type="email" class="font-size-11 form-control form-control-sm @error('email') is-invalid @enderror" value="{{ old('email') }}" name="email" required>
                            @error('email') 
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-1">
                            <label class="form-label mb-1">Level</label>
                            <select name="role" class="form-select form-select-sm font-size-11 @error('role') is-invalid @enderror" required>
                                <option value="">-- Pilihan --</option>
                                <option value="1" {{ (old('role') === '1' ) ? "selected=selected" : "" }} > Administrator </option>
                                <option value="2" {{ (old('role') === '2' ) ? "selected=selected" : "" }} > Ketua </option>
                                <option value="3" {{ (old('role') === '3' ) ? "selected=selected" : "" }} > Wakil Ketua </option>
                                <option value="4" {{ (old('role') === '4' ) ? "selected=selected" : "" }} > Kepala Prodi </option>
                                <option value="5" {{ (old('role') === '5' ) ? "selected=selected" : "" }} > BAAK </option>
                                <option value="6" {{ (old('role') === '6' ) ? "selected=selected" : "" }} > Staff/Karyawan </option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-1">
                            <label class="form-label mb-1" for="username">Username</label>
                            <input type="test" class="font-size-11 form-control form-control-sm @error('username') is-invalid @enderror" value="{{ old('username') }}" name="username" placeholder="username" required>
                            @error('username') 
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-1">
                            <label class="form-label mb-1" for="password">Password</label>
                            <input type="password" class="font-size-11 form-control form-control-sm @error('password') is-invalid @enderror" name="password" required>
                            @error('password') 
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-1">
                            <label class="form-label mb-1" for="confirm_password">Ulangi Password</label>
                            <input type="password" class="font-size-11 form-control form-control-sm @error('confirm_password') is-invalid @enderror"  name="confirm_password" required>
                            @error('confirm_password') 
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="text-center mt-3">
                            <button type="submit" name="uploadFile" class="btn btn-success waves-effect waves-light font-size-11">Simpan</button>
                        </div>
                    </form>               
            </div>
        </div>
    </div>
</div>
