<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('news')->insert([

            [
                'title' => 'PT PIPPELINE TECHNOLOGIES INDONESIA Resmikan Kantor Baru',
                'image' => 'news1.jpg',
                'content' => 'PT PIPPELINE TECHNOLOGIES INDONESIA resmi membuka kantor baru di Jogjakarta sebagai langkah strategis dalam meningkatkan kualitas layanan dan pengembangan bisnis digital perusahaan. Peresmian kantor baru ini menjadi bagian dari komitmen perusahaan untuk menciptakan lingkungan kerja yang lebih nyaman, modern, dan produktif bagi seluruh karyawan.

Perusahaan yang bergerak di bidang teknologi kreatif dan layanan digital ini terus mengalami perkembangan pesat dalam beberapa tahun terakhir. Dengan meningkatnya jumlah klien serta kebutuhan operasional perusahaan, kantor baru diharapkan mampu mendukung aktivitas kerja yang lebih efisien dan profesional.

Selain menghadirkan fasilitas kerja yang lebih lengkap, kantor baru PT PIPPELINE TECHNOLOGIES INDONESIA juga dirancang dengan konsep modern dan kolaboratif untuk meningkatkan kreativitas tim. Perusahaan berharap langkah ini dapat memperkuat posisi mereka sebagai perusahaan teknologi digital yang terus berkembang di Indonesia.',
                'published_date' => '2023-06-10',
            ],

            [
                'title' => 'Inovasi Sistem Digital Terbaru dari PT PIPPELINE TECHNOLOGIES INDONESIA',
                'image' => 'news2.jpg',
                'content' => 'PT PIPPELINE TECHNOLOGIES INDONESIA kembali menghadirkan inovasi sistem digital terbaru untuk mendukung transformasi bisnis modern. Sistem yang dikembangkan ini dirancang untuk membantu perusahaan dalam meningkatkan efisiensi operasional, pengelolaan data, serta kualitas pelayanan kepada klien.

Teknologi terbaru yang diperkenalkan perusahaan memanfaatkan sistem berbasis cloud dan integrasi digital yang memungkinkan proses kerja menjadi lebih cepat dan terstruktur. Selain itu, perusahaan juga fokus pada pengembangan keamanan data dan stabilitas sistem agar mampu memenuhi kebutuhan bisnis digital saat ini.

Melalui inovasi ini, PT PIPPELINE TECHNOLOGIES INDONESIA berharap dapat memberikan solusi teknologi yang lebih efektif bagi perusahaan mitra serta meningkatkan daya saing bisnis di era digital yang terus berkembang.',
                'published_date' => '2024-04-15',
            ],

            [
                'title' => 'PT PIPPELINE TECHNOLOGIES INDONESIA Gelar Seminar Teknologi',
                'image' => 'news3.jpg',
                'content' => 'PT PIPPELINE TECHNOLOGIES INDONESIA mengadakan seminar teknologi yang diikuti oleh mahasiswa, pelaku industri, dan masyarakat umum. Kegiatan ini bertujuan untuk memperkenalkan perkembangan teknologi digital terbaru sekaligus meningkatkan pemahaman masyarakat mengenai pentingnya transformasi digital di era modern.

Dalam seminar tersebut, perusahaan menghadirkan berbagai pembicara profesional yang membahas topik seputar pengembangan sistem digital, keamanan data, serta peluang karir di bidang teknologi informasi. Peserta juga diberikan kesempatan untuk berdiskusi langsung mengenai tantangan dan perkembangan dunia teknologi saat ini.

Kegiatan seminar ini mendapat respon positif dari peserta karena dinilai mampu memberikan wawasan baru mengenai perkembangan industri digital dan pentingnya inovasi teknologi dalam dunia kerja.',
                'published_date' => '2025-09-20',
            ],

            [
                'title' => 'Kerjasama Strategis PT PIPPELINE TECHNOLOGIES INDONESIA dengan Startup Lokal',
                'image' => 'news4.jpg',
                'content' => 'PT PIPPELINE TECHNOLOGIES INDONESIA menjalin kerjasama strategis dengan beberapa startup lokal dalam pengembangan solusi digital dan layanan teknologi kreatif. Kerjasama ini dilakukan sebagai upaya perusahaan untuk mendukung pertumbuhan ekosistem digital di Indonesia.

Melalui kolaborasi tersebut, perusahaan akan mengembangkan berbagai layanan berbasis teknologi modern yang dapat membantu meningkatkan efisiensi bisnis dan kualitas pelayanan digital. Selain itu, kerjasama ini juga membuka peluang bagi startup lokal untuk berkembang bersama dalam industri teknologi yang semakin kompetitif.

PT PIPPELINE TECHNOLOGIES INDONESIA berharap kolaborasi ini dapat menciptakan inovasi baru, memperluas jaringan bisnis, dan memberikan kontribusi positif terhadap perkembangan industri digital nasional.',
                'published_date' => '2026-01-25',
            ],

        ]);
    }
}