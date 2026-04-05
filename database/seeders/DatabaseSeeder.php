<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // إنشاء 3 مستخدمين
        User::factory(3)->create();

        // إنشاء التصنيفات
        Category::create(['name' => 'Work', 'color' => '#ff0000']);        
        Category::create(['name' => 'Study', 'color' => '#00ff00']);       
        Category::create(['name' => 'Personal', 'color' => '#0000ff']);    
        Category::create(['name' => 'Health', 'color' => '#ffff00']);      
        Category::create(['name' => 'Finance', 'color' => '#ff00ff']);     
    }
}