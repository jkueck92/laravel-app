<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BreathingApparatuseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('breathing_apparatuses')->insert(
            [
                [
                    'identifier' => 'PA01',
                ],
                [
                    'identifier' => 'PA02',
                ],
                [
                    'identifier' => 'PA03',
                ],
                [   
                    'identifier' => 'PA04',
                ],
                [
                    'identifier' => 'PA05',
                ],
                [
                    'identifier' => 'PA06',
                ],
                [
                    'identifier' => 'PA07',
                ],
                [
                    'identifier' => 'PA08',
                ],
                [
                    'identifier' => 'PA09',
                ],
                [
                    'identifier' => 'PA10',
                ],
                [
                    'identifier' => 'PA11',
                ],
                [
                    'identifier' => 'PA12',
                ],
                [
                    'identifier' => 'PA13',
                ],
                [
                    'identifier' => 'PA14',
                ],
                [
                    'identifier' => 'RG01',
                ],
                [
                    'identifier' => 'RG02',
                ]
            ]
        );
    }
}
