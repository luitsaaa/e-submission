<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Subject;
use App\Models\Assignment;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ==========================================
        // Create Admin (Dosen)
        // ==========================================
        $admin = User::create([
            'name' => 'Dr. Ahmad Ridwan',
            'email' => 'admin@esubmission.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '081234567890',
        ]);

        $admin2 = User::create([
            'name' => 'Dr. Siti Nurhaliza',
            'email' => 'dosen2@esubmission.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '081234567891',
        ]);

        $this->command->info('✅ Admin accounts created');

        // ==========================================
        // Create Students (Mahasiswa)
        // Role is ALWAYS 'student'
        // ==========================================
        $students = [
            [
                'name' => 'Budi Santoso',
                'email' => 'student@esubmission.com',
                'npm' => '2024001',
                'phone' => '081234567892',
            ],
            [
                'name' => 'Ani Wijaya',
                'email' => 'ani@student.com',
                'npm' => '2024002',
                'phone' => '081234567893',
            ],
            [
                'name' => 'Chandra Pratama',
                'email' => 'chandra@student.com',
                'npm' => '2024003',
                'phone' => '081234567894',
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'dewi@student.com',
                'npm' => '2024004',
                'phone' => '081234567895',
            ],
            [
                'name' => 'Eko Saputra',
                'email' => 'eko@student.com',
                'npm' => '2024005',
                'phone' => '081234567896',
            ],
        ];

        foreach ($students as $studentData) {
            User::create([
                'name' => $studentData['name'],
                'email' => $studentData['email'],
                'password' => Hash::make('password123'),
                'role' => 'student', // ALWAYS student
                'npm' => $studentData['npm'],
                'phone' => $studentData['phone'],
            ]);
        }

        $this->command->info('✅ Student accounts created');

        // ==========================================
        // Create Subjects (Mata Kuliah)
        // ==========================================
        $subjects = [
            [
                'name' => 'Pemrograman Web',
                'code' => 'TIF101',
                'description' => 'Mata kuliah yang membahas tentang pengembangan website menggunakan teknologi web modern.',
                'teacher_id' => $admin->id,
            ],
            [
                'name' => 'Basis Data',
                'code' => 'TIF102',
                'description' => 'Mata kuliah yang membahas konsep dan implementasi database relasional.',
                'teacher_id' => $admin->id,
            ],
            [
                'name' => 'Algoritma dan Struktur Data',
                'code' => 'TIF103',
                'description' => 'Mata kuliah yang membahas algoritma pemrograman dan struktur data.',
                'teacher_id' => $admin2->id,
            ],
            [
                'name' => 'Rekayasa Perangkat Lunak',
                'code' => 'TIF104',
                'description' => 'Mata kuliah yang membahas metodologi pengembangan software.',
                'teacher_id' => $admin2->id,
            ],
        ];

        foreach ($subjects as $subjectData) {
            $subject = Subject::create($subjectData);

            // Create assignments for each subject
            $assignments = [
                [
                    'title' => 'Tugas 1 - ' . $subject->name,
                    'description' => 'Buatlah aplikasi sederhana sesuai dengan materi yang telah dipelajari. Kumpulkan dalam bentuk file PDF atau ZIP.',
                    'deadline' => now()->addDays(7),
                    'max_score' => 100,
                ],
                [
                    'title' => 'Tugas 2 - ' . $subject->name,
                    'description' => 'Analisis dan buat laporan mengenai studi kasus yang telah diberikan.',
                    'deadline' => now()->addDays(14),
                    'max_score' => 100,
                ],
                [
                    'title' => 'Tugas 3 - ' . $subject->name,
                    'description' => 'Implementasikan fitur-fitur yang telah dijelaskan pada pertemuan terakhir.',
                    'deadline' => now()->addDays(21),
                    'max_score' => 100,
                ],
            ];

            foreach ($assignments as $assignmentData) {
                Assignment::create([
                    'subject_id' => $subject->id,
                    'title' => $assignmentData['title'],
                    'description' => $assignmentData['description'],
                    'deadline' => $assignmentData['deadline'],
                    'max_score' => $assignmentData['max_score'],
                    'is_active' => true,
                ]);
            }
        }

        $this->command->info('✅ Subjects and assignments created');

        // ==========================================
        // Summary
        // ==========================================
        $this->command->info('');
        $this->command->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('🎉 Database seeded successfully!');
        $this->command->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('');
        $this->command->info('👨‍🏫 ADMIN LOGIN:');
        $this->command->line('   Email: admin@esubmission.com');
        $this->command->line('   Password: password123');
        $this->command->info('');
        $this->command->info('👨‍🎓 STUDENT LOGIN:');
        $this->command->line('   Email: student@esubmission.com');
        $this->command->line('   Password: password123');
        $this->command->info('');
        $this->command->line('📝 Other students:');
        $this->command->line('   - ani@student.com');
        $this->command->line('   - chandra@student.com');
        $this->command->line('   - dewi@student.com');
        $this->command->line('   - eko@student.com');
        $this->command->line('   All passwords: password123');
        $this->command->info('');
        $this->command->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
    }
}