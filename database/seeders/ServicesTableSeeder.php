<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ServicesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable foreign key checks and truncate
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('services')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $now = Carbon::now();

        $services = [
            ['category' => 'Hematology', 'name' => 'CBC', 'price' => 180],
            ['category' => 'Hematology', 'name' => 'Bleeding Time', 'price' => 80],
            ['category' => 'Hematology', 'name' => 'Clotting Time', 'price' => 80],
            ['category' => 'Hematology', 'name' => 'Platelet Count', 'price' => 75],
            ['category' => 'Hematology', 'name' => 'Hematocrit / Hemoglobin', 'price' => 75],

            ['category' => 'Immunology', 'name' => 'TSH', 'price' => 600],
            ['category' => 'Immunology', 'name' => 'T4', 'price' => 545],  // ✅ Added T4
            ['category' => 'Immunology', 'name' => 'T3', 'price' => 545],
            ['category' => 'Immunology', 'name' => 'FT3', 'price' => 545],
            ['category' => 'Immunology', 'name' => 'FT4', 'price' => 545],

            ['category' => 'Serology', 'name' => 'Blood Typing', 'price' => 140],
            ['category' => 'Serology', 'name' => 'HAV', 'price' => 470],
            ['category' => 'Serology', 'name' => 'HBsAg', 'price' => 320],
            ['category' => 'Serology', 'name' => 'Syphilis', 'price' => 310],
            ['category' => 'Serology', 'name' => 'Typhidot', 'price' => 620],
            ['category' => 'Serology', 'name' => 'HIV', 'price' => 1200],
            ['category' => 'Serology', 'name' => 'Dengue Test', 'price' => 430],
            ['category' => 'Serology', 'name' => 'Pregnancy Test (Serum)', 'price' => 170],

            ['category' => 'Microscopy', 'name' => 'Urinalysis', 'price' => 100],
            ['category' => 'Microscopy', 'name' => 'Stool Exam', 'price' => 70],
            ['category' => 'Microscopy', 'name' => 'Pregnancy Test (Urine)', 'price' => 150],

            ['category' => 'Chemistry', 'name' => 'Lipid Panel', 'price' => 400],
            ['category' => 'Chemistry', 'name' => 'Cholesterol', 'price' => 110],
            ['category' => 'Chemistry', 'name' => 'Triglycerides', 'price' => 140],
            ['category' => 'Chemistry', 'name' => 'HDL/LDL', 'price' => 200],
            ['category' => 'Chemistry', 'name' => 'FBS/RBS', 'price' => 100],
            ['category' => 'Chemistry', 'name' => 'OGTT', 'price' => 450],
            ['category' => 'Chemistry', 'name' => 'HbA1C', 'price' => 670],
            ['category' => 'Chemistry', 'name' => 'SGOT / AST', 'price' => 170],
            ['category' => 'Chemistry', 'name' => 'SGPT / ALT', 'price' => 170],
            ['category' => 'Chemistry', 'name' => 'Uric Acid', 'price' => 110],
            ['category' => 'Chemistry', 'name' => 'Creatinine', 'price' => 110],
            ['category' => 'Chemistry', 'name' => 'BUN', 'price' => 110],
            ['category' => 'Chemistry', 'name' => 'Sodium', 'price' => 280],
            ['category' => 'Chemistry', 'name' => 'Potassium', 'price' => 280],
            ['category' => 'Chemistry', 'name' => 'Chloride', 'price' => 280],

            ['category' => 'Others', 'name' => 'Chest X-ray', 'price' => 200],
            ['category' => 'Others', 'name' => 'Drug Test', 'price' => 350],
            ['category' => 'Others', 'name' => 'ECG 12 Leads', 'price' => 300],
            ['category' => 'Others', 'name' => 'Flu Vaccine', 'price' => 800],
            ['category' => 'Others', 'name' => 'Pneumonia Vaccine', 'price' => 1900],
            ['category' => 'Others', 'name' => 'Pneumonia Vaccine 13 (PCV 13)', 'price' => 3800],
        ];

        // Add timestamps
        foreach ($services as &$service) {
            $service['created_at'] = $now;
            $service['updated_at'] = $now;
        }

        DB::table('services')->insert($services);
    }
}
