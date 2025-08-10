<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Users extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('id')->primary()->comment('id users');
            $table->string('nama');
            $table->string('email')->unique('email');
            $table->string('username')->unique('username');
            $table->string('password');
            $table->rememberToken();
            $table->enum('role', ['0','1','2','3','4','5','6'])->default(false);
            $table->enum('account_status', ['0', '1'])->default(false);
            $table->enum('blokir', ['0', '1'])->default(false);
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
