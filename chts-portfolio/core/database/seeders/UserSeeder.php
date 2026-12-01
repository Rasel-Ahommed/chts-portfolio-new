<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::query()->firstOrNew([
            'username' => 'username',
        ]);

        $user->firstname = 'User';
        $user->lastname = 'Name';
        $user->username = 'username';
        $user->email = 'username@example.com';
        $user->dial_code = null;
        $user->mobile = null;
        $user->image = null;
        $user->country_name = null;
        $user->country_code = null;
        $user->city = null;
        $user->state = null;
        $user->zip = null;
        $user->address = null;
        $user->status = 1;
        $user->ev = 1;
        $user->sv = 1;
        $user->profile_complete = 1;
        $user->ver_code = null;
        $user->er_code_send_at = null;
        $user->ban_reason = null;
        $user->password = Hash::make('username');

        $user->save();
    }
}
