<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class InvoicePeriodsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \DB::table('invoice_periods')->delete();

        \DB::table('invoice_periods')->insert([
            0 => [
                'created_at' => '2021-11-12 14:04:39',
                'id' => 1,
                'name' => 'January',
                'updated_at' => '2021-11-12 14:04:39',
            ],
            1 => [
                'created_at' => '2021-11-12 14:08:38',
                'id' => 2,
                'name' => 'February',
                'updated_at' => '2021-11-12 14:08:38',
            ],
            2 => [
                'created_at' => '2021-11-12 14:23:31',
                'id' => 3,
                'name' => 'March',
                'updated_at' => '2021-11-12 14:23:31',
            ],
            3 => [
                'created_at' => '2021-12-21 23:14:52',
                'id' => 4,
                'name' => 'April',
                'updated_at' => '2021-12-21 23:14:52',
            ],
            4 => [
                'created_at' => '2021-12-21 23:14:56',
                'id' => 5,
                'name' => 'May',
                'updated_at' => '2021-12-21 23:14:56',
            ],
            5 => [
                'created_at' => '2021-12-21 23:15:00',
                'id' => 6,
                'name' => 'June',
                'updated_at' => '2021-12-21 23:15:00',
            ],
            6 => [
                'created_at' => '2021-12-21 23:15:03',
                'id' => 7,
                'name' => 'July',
                'updated_at' => '2021-12-21 23:15:03',
            ],
            7 => [
                'created_at' => '2021-12-21 23:15:06',
                'id' => 8,
                'name' => 'August',
                'updated_at' => '2021-12-21 23:15:06',
            ],
            8 => [
                'created_at' => '2021-12-21 23:15:10',
                'id' => 9,
                'name' => 'September',
                'updated_at' => '2021-12-21 23:15:10',
            ],
            9 => [
                'created_at' => '2021-12-21 23:15:13',
                'id' => 10,
                'name' => 'October',
                'updated_at' => '2021-12-21 23:15:13',
            ],
            10 => [
                'created_at' => '2021-12-21 23:15:17',
                'id' => 11,
                'name' => 'November',
                'updated_at' => '2021-12-21 23:15:17',
            ],
            11 => [
                'created_at' => '2021-12-21 23:15:20',
                'id' => 12,
                'name' => 'December',
                'updated_at' => '2021-12-21 23:15:20',
            ],
            12 => [
                'created_at' => '2021-12-21 23:15:25',
                'id' => 13,
                'name' => 'Jan - Mar',
                'updated_at' => '2021-12-21 23:15:25',
            ],
            13 => [
                'created_at' => '2021-12-21 23:15:46',
                'id' => 14,
                'name' => 'Apr - Jun',
                'updated_at' => '2021-12-21 23:15:46',
            ],
            14 => [
                'created_at' => '2021-12-21 23:16:04',
                'id' => 15,
                'name' => 'Jul - Sept',
                'updated_at' => '2021-12-21 23:16:04',
            ],
            15 => [
                'created_at' => '2021-12-21 23:16:12',
                'id' => 16,
                'name' => 'Oct - Dec',
                'updated_at' => '2021-12-21 23:16:12',
            ],
        ]);
    }
}
