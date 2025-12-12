<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories=[
            'play',
            'study',
            'test',
            'personal',
            'work'
        ];
        foreach($categories as $c)
            Category::create(['name'=>$c]);
    }
}
