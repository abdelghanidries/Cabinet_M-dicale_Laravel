<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Admin;
use App\Models\doctor;
use Hash;
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

       
        
        // User::create([
            
        //     'name'=>'user2',
        //     'surname'=>'user1',
        //     'email' => 'user5@gmail.com',
        //     'birthday'=>'2001-02-01',
        //     'password'=>Hash::make('123456'),
            
            
        // ]);
        Admin::create([
            
            'name'=>'Admin',
            'email' => 'Admin@gmail.com',  
            'password'=>Hash::make('qwertyui'),
            
            
        ]);
        // User::create([
            
        //     'name'=>'user555',
        //     'surname'=>'user55',
        //     'email' => 'user555@gmail.com',
        //     'birthday'=>'2001-02-01',
        //     'password'=>Hash::make('123456'),
            
            
        // ]);


    }
}
