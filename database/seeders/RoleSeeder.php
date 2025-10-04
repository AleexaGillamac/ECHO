<?php
namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::insert([
            ['name'       => 'admin',
                'description' => 'Administrator with full access',
            ],
            ['name'       => 'director',
                'description' => 'Director with elevated privileges',
            ],
            ['name'       => 'employee',
                'description' => 'Employee with standard access',
            ],
            ['name'       => 'user',
                'description' => 'Regular user with limited access',
            ],
        ]);
    }
}
