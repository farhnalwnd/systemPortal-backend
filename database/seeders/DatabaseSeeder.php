<?php

namespace Database\Seeders;

use App\Models\department;
use App\Models\menu_mgt;
use App\Models\modul_mgt;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        department::factory()->create([
            'name' => 'Human Resources',
            'slug' => 'human-resources',
        ]);

        User::factory()->create([
            'email' => 'test@example.com',
        ]);

        menu_mgt::factory()->create([
            'menu_name' => 'Dashboard',
            'module_id' => 1,
            'content_id' => 1,
            'display_order' => 1,
            'menu_level' => 1,
            'is_active' => true,
        ]);

        modul_mgt::factory()->create([
            'modul_name' => 'Administration',
            'modul_description' => 'Admin related functionalities',
            'category' => 'Admin',
        ]);
    }
}
