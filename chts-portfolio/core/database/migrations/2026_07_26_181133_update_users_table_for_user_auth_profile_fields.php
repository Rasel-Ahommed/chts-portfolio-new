<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('firstname', 40)->nullable()->after('id');
            $table->string('lastname', 40)->nullable()->after('firstname');
            $table->string('username', 40)->unique()->nullable()->after('lastname');
            $table->string('dial_code', 40)->nullable()->after('email');
            $table->string('mobile', 40)->nullable()->after('dial_code');
            $table->string('image', 255)->nullable()->after('password');
            $table->string('country_name', 255)->nullable()->after('image');
            $table->string('country_code', 40)->nullable()->after('country_name');
            $table->string('city', 255)->nullable()->after('country_code');
            $table->string('state', 255)->nullable()->after('city');
            $table->string('zip', 255)->nullable()->after('state');
            $table->text('address')->nullable()->after('zip');
            $table->tinyInteger('status')->default(1)->comment('0: banned, 1: active')->after('address');
            $table->tinyInteger('ev')->default(0)->comment('0: email unverified, 1: email verified')->after('status');
            $table->tinyInteger('sv')->default(0)->comment('0: mobile unverified, 1: mobile verified')->after('ev');
            $table->tinyInteger('profile_complete')->default(0)->after('sv');
            $table->string('ver_code', 40)->nullable()->comment('stores verification code')->after('profile_complete');
            $table->dateTime('er_code_send_at')->nullable()->comment('verification send time')->after('ver_code');
            $table->string('ban_reason', 255)->nullable()->after('er_code_send_at');

            $table->dropColumn('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('name')->nullable()->after('id');

            $table->dropColumn([
                'firstname',
                'lastname',
                'username',
                'dial_code',
                'mobile',
                'image',
                'country_name',
                'country_code',
                'city',
                'state',
                'zip',
                'address',
                'status',
                'ev',
                'sv',
                'profile_complete',
                'ver_code',
                'er_code_send_at',
                'ban_reason',
                'provider',
                'provider_id',
            ]);
        });
    }
};
