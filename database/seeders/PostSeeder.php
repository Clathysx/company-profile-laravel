<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        Post::create([
            'title' => 'Pentingnya Image Editing dalam E-commerce',
            'content' => 'Gambar produk yang berkualitas tinggi dapat meningkatkan kepercayaan pelanggan dan penjualan.'
        ]);

        Post::create([
            'title' => 'Peran Editing dalam Industri Fashion',
            'content' => 'Editing membantu menciptakan tampilan visual yang menarik dan profesional untuk brand fashion.'
        ]);
    }
}