<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class MailServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     * @return void
     */
    public function register()
    {
            //ambil data pada tabel setting_app
        // if(!empty(DB::table('setting_app')->first())){
        //     $mail = DB::table('setting_app')->first();

        //     if ($mail) {

        //         //buat configurasi email server
        //         $config = [
        //             'driver'  => $mail->driver,
        //             'host'  => $mail->host,
        //             'port'  => $mail->port,
        //             'from'  => array('address' => $mail->from, 'name' => $mail->nama_app),
        //             'encryption'  => $mail->ssl_tls,
        //             'username'  => $mail->username,
        //             'password'  => decrypt($mail->pass),
        //             'sendmail'  => '/usr/sbin/sendmail -bs',
        //             'pretend'   => false,

        //         ];

        //         Config::set('mail', $config);
        //     }
        // }

    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
