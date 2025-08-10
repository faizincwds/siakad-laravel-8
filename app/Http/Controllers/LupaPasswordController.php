<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Mail\VerifyEmail;
use App\Mail\ResetPassword;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Rules\MatchOldPassword;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class LupaPasswordController extends Controller
{
    public function index()
    {
        $app    = DB::table('setting_app')->first();
        $title = 'Reset Password';
        return view('lupa_password', compact(['app','title']));
    }

    public function generate($id)
    {
        // $id = encrypt(1);
        $random_pass = Str::random(8);
        $random_key = Hash::make($random_pass);
        $data = DB::table('users')->where('users.id', decrypt($id))->update([
            'password' => $random_key,
            'remember_token' => Str::random(24),
            'updated_at' => date('Y-m-d H:i:s'),

        ]);

        if ($data) {
            session()->flash('berhasil',$random_pass);
            return back()->with('success', 'Password berhasil diubah');
        }

        return back()->with('error', 'Maaf Terjadi Kesalahan. Data Gagal Dimuat! ');

    }

    public function update(Request $request, $id)
    {
        if ($data = User::find(decrypt($id))) {
 
            if ($request['simpan'] == 'updateProfil') {

                $request->validate([
                    'nama' => 'required|min:3',
                    'email' => 'required|email',
                ]);

                $data->update([
                    'nama' => $request['nama'],
                    'email' => $request['email'],
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);

                if ($data) {
                    return back()->with('success', 'Data berhasil diupdate! ');
                }
            }

            $request->validate([
                'old_password' => ['required', new MatchOldPassword],
                'new_password' => 'required|min:5',
                'confirm_password' => 'required|required_with:new_password|same:new_password|min:4',
            ]);

            User::find(auth()->user()->id)->update(['password' => Hash::make($request->new_password)]);

            return back()->with('success', 'Password berhasil diupdate! ');
        }

        return back()->with('error', 'Maaf Terjadi Kesalahan. Data Gagal Dimuat! ');
    }

    public function resend()
    {
        $title = 'Kirim Ulang Verifikasi';
        $app    = DB::table('setting_app')->first();
        
        return view('resend-verify',  compact(['app', 'title']));
    }

    public function sender(Request $request)
    {
        // dd($request->all());
        $rules = [
            'email' => 'required|email',
        ];

        $validator =  validator($request->all(), $rules);
        
        if ($validator->fails()) {
            return back()
                ->withErrors(['email' => 'Alamat email tidak valid'])
                ->withInput();
        }

        $user = DB::table('users')->where('email', $request->email)->first();
        if (!$user) {
            
           return back()->withErrors(['email' => 'Alamat email tidak ada di sistem kami'])->withInput();

        }

        $app = DB::table('setting_app')->first();

        if($request->tombol == 'verify'){

            $url = url('/token?confirm=' . $user->remember_token);
            $data = [
                'nama' => $user->nama,
                'email' => $request->email,
                'url' => $url,
                'app' => $app,
            ];

            
            Mail::to($data['email'])->send(new VerifyEmail($data));


            return redirect('/resend')->with('success', 'Berhasil Terkirim! Silahkan buka inbox/spam pada alamat email Anda.');
        }
        
        if($request->tombol == 'reset'){

            $url = url('/token?reset=' . $user->remember_token);
            $data = [
                'nama' => $user->nama,
                'email' => $request->email,
                'url' => $url,
                'app' => $app,
            ];
            
            Mail::to($data['email'])->send(new ResetPassword($data));

            return redirect('/auth/lupa-password')->with('success', 'Berhasil Terkirim! Silahkan buka inbox/spam pada alamat email Anda.');

        }

    }

    public function verify(Request $request)
    {
        $app = DB::table('setting_app')->first();
        
        //untuk link confirm
        if($request->confirm){

            $confirm = DB::table('users')->where('remember_token', $request->confirm);
            // dd($confirm);
            if ($confirm->first()) {

                $confirm->update([
                    'account_status' => '1',
                    'remember_token' => Str::random(60),
                ]);

                return redirect('/auth')->with('success', 'Aktivasi Akun Berhasil! Sekarang Anda dapat login.');
            }

            return redirect('/auth')->with('verify', 'Link telah kadaluarsa!');

        }
        
        //untuk link reset password
        if($request->reset){
            
            // dd($request->_token);
            $title = 'Ubah Password';
            $reset = DB::table('users')->where('remember_token', $request->reset);


            if ($reset->first()) {

                if ($request->_token) {
                    $rules = [
                        'password' => 'required|min:4',
                        'confirm_password' => 'required|required_with:password|same:password|min:4',
                    ];

                    $validator =  validator($request->all(), $rules);

                    if ($validator->fails()) {
                        return back()
                            ->withErrors($validator)
                            ->withInput();
                    }

                    $reset->update([
                        'password' => Hash::make($request->password),
                        'remember_token' => Str::random(60),
                    ]);

                    // dd($dd);

                    return redirect('/auth')->with('success', 'Password berhasil diubah! Silahkan login');

                }
                
                return view('reset', compact(['app', 'title']));

            }

            return redirect('/auth/lupa-password')->with('reset', 'Link telah kadaluarsa! Silahkan reset ulang.');

        }

        return redirect('/');

    }
}
