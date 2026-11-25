<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\MataKuliah;
use App\Models\Material;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $dosen = User::updateOrCreate(
            ['email' => 'dosen@celoe.test'],
            [
                'name' => 'Dr. Ir. Budi Santoso, M.T.',
                'password' => Hash::make('dosen123'),
                'role' => 'dosen',
                'nomor_induk' => '198501012015041001',
            ]
        );

        $mahasiswa1 = User::updateOrCreate(
            ['email' => 'mahasiswa@celoe.test'],
            [
                'name' => 'Ahmad Pratama',
                'password' => Hash::make('mahasiswa123'),
                'role' => 'mahasiswa',
                'nomor_induk' => '1301210001',
            ]
        );

        $mahasiswa2 = User::updateOrCreate(
            ['email' => 'siti@celoe.test'],
            [
                'name' => 'Siti Nurhaliza',
                'password' => Hash::make('mahasiswa123'),
                'role' => 'mahasiswa',
                'nomor_induk' => '1301210002',
            ]
        );

        $course1 = MataKuliah::updateOrCreate(
            ['kode_mk' => 'IF301'],
            [
                'nama_mk' => 'Pengembangan Aplikasi Website',
                'deskripsi' => 'Mata kuliah yang membahas arsitektur aplikasi web modern menggunakan framework Laravel, MVC, Eloquent ORM, dan keamanan web.',
                'sks' => 4,
                'semester' => 'Ganjil 2026/2027',
                'dosen_id' => $dosen->id,
            ]
        );

        $course2 = MataKuliah::updateOrCreate(
            ['kode_mk' => 'IF302'],
            [
                'nama_mk' => 'Basis Data Relasional',
                'deskripsi' => 'Konsep perancangan basis data, normalisasi, SQL, dan pengelolaan data relasional.',
                'sks' => 3,
                'semester' => 'Genap 2026/2027',
                'dosen_id' => $dosen->id,
            ]
        );

        $course3 = MataKuliah::updateOrCreate(
            ['kode_mk' => 'IF303'],
            [
                'nama_mk' => 'Algoritma dan Pemrograman',
                'deskripsi' => 'Pengenalan algoritma, struktur kontrol, fungsi, dan pemecahan masalah menggunakan pemrograman.',
                'sks' => 2,
                'semester' => 'Ganjil 2025/2026',
                'dosen_id' => $dosen->id,
            ]
        );

        foreach ([$course1, $course2] as $course) {
            $course->students()->syncWithoutDetaching([
                $mahasiswa1->id => ['status' => 'approved'],
                $mahasiswa2->id => ['status' => 'approved'],
            ]);
        }

        Material::updateOrCreate(
            ['course_id' => $course1->id, 'minggu_ke' => 1, 'urutan' => 1],
            [
                'judul' => 'Pengenalan Arsitektur MVC & Routing di Laravel 12',
                'konten' => 'Mempelajari alur HTTP Request, Route Middleware, Controller, dan pembuatan View menggunakan Blade Template.',
            ]
        );

        $assignment1 = Assignment::updateOrCreate(
            ['course_id' => $course1->id, 'judul' => 'Implementasi Middleware & Eloquent ORM'],
            [
                'deskripsi' => 'Jelaskan cara kerja Route Middleware dan praktik penggunaan relasi Eloquent ORM pada Laravel.',
                'deadline' => now()->addDays(14),
            ]
        );

        $assignment2 = Assignment::updateOrCreate(
            ['course_id' => $course2->id, 'judul' => 'Perancangan Basis Data Relasional'],
            [
                'deskripsi' => 'Jelaskan proses normalisasi basis data dan berikan contoh relasi antar tabel.',
                'deadline' => now()->addDays(21),
            ]
        );

        Submission::updateOrCreate(
            ['assignment_id' => $assignment1->id, 'user_id' => $mahasiswa1->id],
            [
                'jawaban' => 'Route middleware digunakan untuk memeriksa autentikasi dan otorisasi sebelum request diteruskan ke controller. Eloquent ORM memudahkan pengelolaan relasi model.',
                'submitted_at' => now()->subHours(5),
                'nilai' => 85,
                'catatan_dosen' => 'Penjelasan sudah baik. Tambahkan contoh implementasi relasi pada pembahasan berikutnya.',
            ]
        );

        Submission::updateOrCreate(
            ['assignment_id' => $assignment1->id, 'user_id' => $mahasiswa2->id],
            [
                'jawaban' => 'Middleware merupakan lapisan pemeriksaan request. Eloquent ORM menyediakan relasi seperti hasMany dan belongsTo untuk menghubungkan model.',
                'submitted_at' => now()->subHours(3),
                'nilai' => 68,
                'catatan_dosen' => 'Konsep utama sudah tepat, tetapi contoh dan penjelasan relasi perlu dilengkapi.',
            ]
        );

        Submission::updateOrCreate(
            ['assignment_id' => $assignment2->id, 'user_id' => $mahasiswa1->id],
            [
                'jawaban' => 'Normalisasi dilakukan untuk mengurangi redundansi dan menjaga konsistensi data. Relasi dapat dibentuk menggunakan primary key dan foreign key.',
                'submitted_at' => now()->subHours(1),
                'nilai' => null,
                'catatan_dosen' => null,
            ]
        );
    }
}
