<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\User;
use App\Models\WeightSetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin users
        User::factory()->admin()->create([
            'name' => 'Admin Sekolah',
            'email' => 'admin@educhiev.com',
            'password' => Hash::make('password'),
            'phone' => '081234567890',
            'bio' => 'Administrator EduChiev Platform',
        ]);

        User::factory()->admin()->create([
            'name' => 'Admin Lainnya',
            'email' => 'admin2@educhiev.com',
            'password' => Hash::make('password'),
        ]);

        // Create student users with achievements
        $students = User::factory(15)->student()->create();
        
        // For first student, use demo credentials
        $students[0]->update([
            'name' => 'Siswa Demo',
            'email' => 'siswa@educhiev.com',
            'password' => Hash::make('password'),
            'nisn' => '0012345678',
            'class' => '12 IPA 1',
        ]);

        // Create achievements for each student
        foreach ($students as $student) {
            // Create verified achievements
            Achievement::factory(3)
                ->for($student, 'user')
                ->akademik()
                ->create();

            Achievement::factory(2)
                ->for($student, 'user')
                ->nonAkademik()
                ->create();

            // Create pending achievements
            Achievement::factory(1)
                ->for($student, 'user')
                ->pending()
                ->create();

            // Create rejected achievements
            Achievement::factory(1)
                ->for($student, 'user')
                ->rejected()
                ->create();
        }

        // Create weight settings
        WeightSetting::create([
            'academic_weight' => 60,
            'non_academic_weight' => 40,
            'updated_by' => User::where('type', 'admin')->first()->id,
        ]);

        $this->command->info('Database seeded successfully!');
        $this->command->info('Demo Account:');
        $this->command->info('  Email: siswa@educhiev.com');
        $this->command->info('  Password: password');
        $this->command->info('Admin Account:');
        $this->command->info('  Email: admin@educhiev.com');
        $this->command->info('  Password: password');
    }
}

