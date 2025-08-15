<?php

namespace Database\Seeders;

use App\Models\StudentRegistration;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudentRegistrationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = [
            [
                'name' => 'Budi Santoso',
                'nisn' => '0012345678',
                'gender' => 'Laki-laki',
                'birth_place' => 'Jakarta',
                'birth_date' => '2008-05-10',
                'religion' => 'Islam',
                'address' => 'Jl. Merdeka No. 1, Jakarta',
                'father_name' => 'Agus Santoso',
                'mother_name' => 'Rina Wati',
                'parent_phone' => '081234567890',
                'previous_school' => 'SMP Negeri 1 Jakarta',
                'status' => 'pending',
            ],
            [
                'name' => 'Citra Lestari',
                'nisn' => '0023456789',
                'gender' => 'Perempuan',
                'birth_place' => 'Bandung',
                'birth_date' => '2008-08-17',
                'religion' => 'Islam',
                'address' => 'Jl. Asia Afrika No. 20, Bandung',
                'father_name' => 'Joko Susilo',
                'mother_name' => 'Siti Aminah',
                'parent_phone' => '081234567891',
                'previous_school' => 'SMP Negeri 5 Bandung',
                'status' => 'verified',
            ],
            [
                'name' => 'Dewi Anggraini',
                'nisn' => '0034567890',
                'gender' => 'Perempuan',
                'birth_place' => 'Surabaya',
                'birth_date' => '2008-03-22',
                'religion' => 'Kristen',
                'address' => 'Jl. Pahlawan No. 15, Surabaya',
                'father_name' => 'Bambang Hartono',
                'mother_name' => 'Maria Yuliana',
                'parent_phone' => '081234567892',
                'previous_school' => 'SMPK St. Louis 1 Surabaya',
                'status' => 'accepted',
            ],
            [
                'name' => 'Eko Prasetyo',
                'nisn' => '0045678901',
                'gender' => 'Laki-laki',
                'birth_place' => 'Yogyakarta',
                'birth_date' => '2008-11-30',
                'religion' => 'Islam',
                'address' => 'Jl. Malioboro No. 50, Yogyakarta',
                'father_name' => 'Slamet Riyadi',
                'mother_name' => 'Endang Pujiastuti',
                'parent_phone' => '081234567893',
                'previous_school' => 'SMP Negeri 8 Yogyakarta',
                'status' => 'rejected',
            ],
            [
                'name' => 'Fitriani Rahayu',
                'nisn' => '0056789012',
                'gender' => 'Perempuan',
                'birth_place' => 'Medan',
                'birth_date' => '2008-01-15',
                'religion' => 'Islam',
                'address' => 'Jl. Gatot Subroto No. 100, Medan',
                'father_name' => 'Ahmad Hidayat',
                'mother_name' => 'Nurhayati',
                'parent_phone' => '081234567894',
                'previous_school' => 'SMP Negeri 1 Medan',
                'status' => 'pending',
            ],
        ];

        foreach ($students as $student) {
            StudentRegistration::create($student);
        }
    }
}