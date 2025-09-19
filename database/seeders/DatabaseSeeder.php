<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Blog;

class DatabaseSeeder extends Seeder
{
    public function run()
{
    $this->call([
        BlogSeeder::class,
    ]);
}

}
