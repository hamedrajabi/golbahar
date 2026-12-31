<?php

namespace Database\Seeders;

use App\Models\Basevalue;
use App\Models\MainpageHeader;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class GolbaharSeeder extends Seeder
{
    /**
     * Seed roles, admin user and site settings.
     */
    public function run()
    {
        Role::firstOrCreate(['id' => 1], ['title' => 'مدیر کل']);
        Role::firstOrCreate(['id' => 2], ['title' => 'کارمند']);

        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'pass' => Hash::make('admin1234'),
                'role_id' => 1,
                'state' => true,
                'createdate' => '',
            ]
        );

        if (! Basevalue::count()) {
            Basevalue::create([
                'title' => 'گلبهار',
                'image_name' => '',
                'address' => '',
                'tel' => '',
                'email' => '',
            ]);
        }

        MainpageHeader::firstOrCreate(['id' => 1], [
            'header_1' => '',
            'p_1' => '',
            'btn_1' => '',
            'btn_2' => '',
            'main_page_image' => '',
        ]);
    }
}
