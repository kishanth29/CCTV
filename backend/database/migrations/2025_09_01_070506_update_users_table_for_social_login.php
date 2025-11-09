<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('first_name')->nullable()->after('id');
            $table->string('last_name')->nullable()->after('first_name');
            $table->string('email')->unique()->after('last_name');
            $table->string('password')->nullable()->after('email');
            $table->string('google_id')->nullable()->unique()->after('password');
            $table->string('apple_id')->nullable()->unique()->after('google_id');
            $table->string('role')->default('customer')->after('apple_id');
            $table->timestamp('email_verified_at')->nullable()->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'first_name',
                'last_name',
                'email',
                'password',
                'google_id',
                'apple_id',
                'role',
                'email_verified_at'
            ]);
        });
    }
};
