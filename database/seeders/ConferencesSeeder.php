<?php

namespace Database\Seeders;

use App\Models\Conference;
use Illuminate\Database\Seeder;

class ConferencesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void;
     */
    public function run(): void
    {
        Conference::insert([
            [
                'title' => 'Konferencija 1',
                'content' => 'Konferincijos aprasymas ir veikla',
                'date' => now()->toDateString(),
            ],
            [
                'title' => 'Konferencija 2',
                'content' => 'Konferincijos veiklos dienos metu',
                'date' => now()->toDateString(),
            ],
        ]);
    }
}
