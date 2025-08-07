<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('users')->delete();
        
        \DB::table('users')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'Hasnain Sadid',
                'email' => 'admin@wanitbd.com',
                'email_verified_at' => NULL,
                'password' => '$2y$12$5anIfslOewEDDoVJpcPcpeaa7O6em9edZ/qqc0Jh0dgtlaXtv6EKW',
                'two_factor_secret' => NULL,
                'two_factor_recovery_codes' => NULL,
                'two_factor_confirmed_at' => NULL,
                'remember_token' => NULL,
                'current_team_id' => NULL,
                'profile_photo_path' => NULL,
                'created_at' => '2025-08-07 08:35:38',
                'updated_at' => '2025-08-07 08:35:38',
            ),
        ));
        
        
    }
}