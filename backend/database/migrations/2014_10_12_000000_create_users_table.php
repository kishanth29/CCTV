<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('email')->unique();
            $table->string('password')->nullable();
            $table->string('env')->nullable(); // only for superadmin as in diagram
            $table->enum('role', ['superadmin', 'admin', 'customer', 'worker'])->default('customer');
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamps();
            // social logins
            $table->string('google_id')->nullable();
            $table->string('apple_id')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
}
;

