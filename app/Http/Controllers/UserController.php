<?php

namespace App\Http\Controllers;

use App\Models\User;
use Hashids\Hashids;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Rules\MatchOldPassword;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (auth()->user()->role == 1) {

        $title  = 'Akun Pengguna';
        $app    = DB::table('setting_app')->first();
        $user   = Auth::user();
        $admin  = DB::table('users')->where('role', '!=', '0')->get();

        $lembaga = DB::table('lembaga')
            ->leftJoin('users', 'users.id', '=', 'lembaga.kd_lembaga')
            ->where('lembaga.kd_lembaga', $user->id)
            ->first();

        return view('app.user.view', compact(['app', 'title', 'user', 'lembaga', 'admin']));

        }else{
            return redirect('/app');
        }

    }

    public function app()
    {
        if (auth()->user()->role == 1) {
            $title  = 'Setting ID Aplikasi';
            $app    = DB::table('setting_app')->first();
            $user   = Auth::user();

                return view('app.user.setApp', compact(['app', 'title', 'user']));
        }else{
            return redirect('/app');
        }

    }

    public function logo(Request $request, $id)
    {

        $request->validate([
            'file_image' => 'required|image'
        ]);

        $nama_file = Str::random(20);
        $extension = $request->file('file_image')->getClientOriginalExtension();
        $filenameSimpan = $nama_file . '_' . time() . '.' . $extension;
        $folder = 'public/images/logo/';
        $path = $request->file('file_image')->storeAs($folder, $filenameSimpan);


        if ($path) {

            if($request['favicon'] == 'favicon'){
                $save = DB::table('setting_app')->where('id', decrypt($id));

                Storage::delete($folder . $save->first()->fav_app);

                $save->update([
                    'fav_app' => $filenameSimpan,
                ]);

                if ($save) {
                    return back()->with('success', 'Favicon berhasil disimpan! ');
                }

            }

            if ($request['logosim'] == 'logosim') {
                $save = DB::table('setting_app')->where('id', decrypt($id));

                Storage::delete($folder . $save->first()->logo_app);

                $save->update([
                    'logo_app' => $filenameSimpan,
                ]);

                if ($save) {
                    return back()->with('success', 'Favicon berhasil disimpan! ');
                }

            }
            if ($request['logoweb'] == 'logoweb') {
                $save = DB::table('setting_app')->where('id', decrypt($id));

                Storage::delete($folder . $save->first()->logo_web);

                $save->update([
                    'logo_web' => $filenameSimpan,
                ]);

                if ($save) {
                    return back()->with('success', 'Favicon berhasil disimpan! ');
                }
            }




            return back()->with('success', 'Logo berhasil disimpan! ');
        }

        return back()->with('info', 'Data Gagal Dimuat! ');
    }

    public function setApp(Request $request, $id)
    {
        // dd($id);
        $request->validate([
            'judul' => 'required|min:2',
            'meta' => 'required',
            'keyword' => 'required',
            'copyright' => 'required',
        ]);

        $data = DB::table('setting_app')->where('id', decrypt($id))->update([
            'nama_app' => $request['judul'],
            'meta_app' => $request['meta'],
            'keyword_app' => $request['keyword'],
            'copyright' => $request['copyright'],
            'email_app' => $request['email_app'],
            'telp' => $request['telp'],
            'jam' => $request['jam'],
            'alamat' => $request['alamat'],
            'maps' => $request['maps'],
        ]);

        // dd($data);

        if($data){
            return back()->with('success', 'Data berhasil diupdate! ');
        }

        return back()->with('info', 'Data Gagal Dimuat! ');
    }

    public function profil()
    {
        $title  = 'Profil';
        $app    = DB::table('setting_app')->first();
        $user   = Auth::user();

        $lembaga = DB::table('lembaga')
        ->join('users', 'users.id', '=', 'lembaga.kd_lembaga')
        ->where('lembaga.kd_lembaga', $user->id)
            ->first();

        //jika admin
        if (auth()->user()->role == 1) {

            $tblembaga  = DB::table('lembaga')
            ->join('users', 'users.id', '=', 'lembaga.kd_lembaga')
            ->where('users.blokir', '0')
            ->orderBy('users.created_at', 'desc')
                ->get();

            return view('app.user.profile', compact(['app', 'title', 'user', 'lembaga', 'tblembaga']));
        }

        return view('app.user.profile', compact(['app', 'title', 'user', 'lembaga']));

    }

    public function add(Request $request)
    {
        $rules = [
            'nama' => 'required|min:3',
            'email' => 'required|min:4|unique:users,email',
            'role'  => 'required',
            'username' => 'required|min:5|unique:users,username',
            'password' => 'required|min:4',
            'confirm_password' => 'required|required_with:password|same:password|min:4',
        ];

        $validator =  validator($request->all(), $rules);
        if ($validator->fails()) {
            return redirect('app/user#admin')
                    ->with('addAdmin', 'Data Tidak Valid!')
                    ->with('error', 'Data Gagal Dimuat!')
                    ->withErrors($validator)
                    ->withInput();
        }

        //membuat akun admin
        $add = DB::table('users')->insert([
            'nama' => $request['nama'],
            'email' => $request['email'],
            'username' => $request['username'],
            'password' => Hash::make($request['password']),
            'remember_token' => Str::random(11),
            'role' => $request['role'],
            'account_status' => '1',
            'blokir' => '0',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        if ($add) {
            return redirect('/app/user#admin')->with('success', 'Data berhasil ditambahkan!');
        }

        return redirect('/app/user#admin')->with('error', 'Data Gagal Dimuat!');

    }

    public function blokir($id)
    {
        $data = DB::table('users')->where('id', $id)->update([
                        'blokir' => '1',
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);

        if($data){
            return back()->with('success', 'Data berhasil blokir!');
        }
        return back()->with('error', 'Data Gagal Dimuat!');
    }

    public function aktif($id)
    {
        $data = DB::table('users')->where('id', $id)->update([
            'blokir' => '0',
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        if ($data) {
            return back()->with('success', 'Data berhasil diaktifkan!');
        }
        return back()->with('error', 'Data Gagal Dimuat!');
    }

    public function json()
    {

        $users  = DB::table('users')->where('role', '!=', '1')->get();

            return DataTables::of($users)
                ->addColumn('action', function ($users) {

                    return '
                        <div class="input-group-text" style="background: unset; border:unset;padding: unset;">
                            <button data-id="' . $users->id . '" data-nama="' . $users->nama . '" data-label="edit"  type="button" class="edit btn btn-sm btn-success py-0 font-size-11">Edit</button>
                            <button data-id="' . $users->id . '" data-nama="' . $users->nama . '" data-label="hps"  type="button" class="hps mx-1 btn btn-sm btn-danger py-0 font-size-11">Hapus</button>
                        </div>
                        ';


                })->make(true);

        return redirect('/');
    }


}
