<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Tambah Data Guru
        $teacherId = DB::table('teachers')->insertGetId([
            'name' => 'Budi Santoso, M.Pd',
            'nip' => '198501012010011001'
        ]);

        // 2. Tambah Data Siswa
        $studentId = DB::table('students')->insertGetId([
            'name' => 'Andi Wijaya',
            'nis' => '2026001'
        ]);

        // 3. Tambah Mata Pelajaran
        $subjectId = DB::table('subjects')->insertGetId([
            'name' => 'Matematika',
            'teacher_id' => $teacherId
        ]);

        // 4. Tambah Nilai (Enrollment)
        DB::table('enrollments')->insert([
            'student_id' => $studentId,
            'subject_id' => $subjectId,
            'grade' => 85.5
        ]);
    }
}