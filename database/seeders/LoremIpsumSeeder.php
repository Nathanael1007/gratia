<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\ContactPerson;
use App\Models\GalleryItem;
use App\Models\Milestone;
use App\Models\OrgMember;
use App\Models\Profile;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class LoremIpsumSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::insert([
            ['key' => 'tagline', 'value' => 'Singing for His Grace', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'org_period', 'value' => 'Periode 2026/2027', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'instagram', 'value' => 'https://instagram.com/gratiachoir', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'youtube', 'value' => 'https://youtube.com/@gratiachoir', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'address', 'value' => 'Universitas Katolik Soegijapranata, Jl. Pawiyatan Luhur IV/1, Bendan Dhuwur, Semarang', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'maps_embed', 'value' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.052861214013!2d110.4042857758778!3d-7.003080768591321!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e708b6555555555%3A0x89753c9e6fcf237!2sUniversitas%20Katolik%20Soegijapranata!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid', 'created_at' => now(), 'updated_at' => now()],
        ]);

        Profile::insert([
            [
                'section' => 'history',
                'title' => 'Sejarah Gratia Choir',
                'body' => "Jejak perjalanan Gratia Choir berakar seiring dengan berdirinya Universitas Katolik (Unika) Soegijapranata Semarang pada tahun 1982. Pada masa awal perjalanannya, kelompok paduan suara tingkat universitas ini telah aktif berpartisipasi mewarnai berbagai dinamika dan perayaan kampus, kendati kala itu belum bernaung di bawah nama resmi maupun struktur keorganisasian yang baku.\n\nMemasuki dekade kedua, tepatnya pada tahun 1991, kelompok paduan suara ini secara resmi dianugerahi nama Gratia Choir. Nama \"Gratia\" diserap dari bahasa Latin yang bermakna Rahmat dan Kasih Karunia, sebagai manifestasi doa serta harapan luhur agar kehadiran kelompok ini senantiasa memancarkan berkat bagi civitas akademika maupun masyarakat luas. Empat tahun berselang, pada tahun 1995, Gratia Choir resmi dilembagakan sebagai salah satu Unit Kegiatan Mahasiswa (UKM) mandiri di bawah naungan bidang kemahasiswaan universitas.\n\nSeiring berjalannya waktu, Gratia Choir bertransformasi dari kelompok pengisi acara seremonial internal menjadi paduan suara kompetitif bertaraf internasional. Berawal dari panggung festival nasional bergengsi seperti Satya Dharma Gita hingga ajang internasional di dalam negeri seperti Bali International Choir Festival (BICF), Gratia Choir terus menempa musikalitas dan kualitas vokal secara konsisten. Puncaknya, dedikasi tanpa henti ini berhasil menembus panggung dunia hingga meraih gelar tertinggi Grand Prix Winner di Varna, Bulgaria pada tahun 2025.",
                'order' => 1,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'section' => 'profile',
                'title' => 'Profil Singkat',
                'body' => "Gratia Choir merupakan Unit Kegiatan Mahasiswa (UKM) Paduan Suara Mahasiswa dari Soegijapranata Catholic University (SCU) / Unika Soegijapranata Semarang. Menyandang nama yang berakar dari bahasa Latin bermakna \"Rahmat\", paduan suara yang resmi berdiri sejak tahun 1991 ini hadir sebagai ruang eksplorasi talenta seni vokal sekaligus pembawa pesan sukacita, kedamaian, dan keharmonisan bagi civitas akademika serta publik luas.\n\nDi lingkungan kampus, Gratia Choir mengemban peran sentral sebagai pelayan liturgi dalam perayaan Misa mingguan kampus, pengiring lagu sakral pada upacara wisuda, serta penampil utama dalam berbagai perhelatan resmi universitas. Ditempa oleh dedikasi tinggi melalui latihan teknik vokal yang disiplin dan penghayatan musikalitas yang mendalam, Gratia Choir senantiasa aktif mengharumkan nama almamater dan Indonesia di kancah paduan suara dunia.\n\nKeunggulan musikal Gratia Choir terbukti nyata lewat pencapaian gemilang pada ajang prestisius 43rd International Choir Competition Prof. Georgi Dimitrov 2025 di Varna, Bulgaria. Tampil sebagai satu-satunya delegasi kebanggaan Indonesia di bawah arahan konduktor Alfonso Andika Wiratma, Gratia Choir sukses menyabet gelar utama Grand Prix Winner, Juara 1 kategori Mixed Choir, Juara 2 kategori Men's and Women's Choir, serta penghargaan khusus The Brightest Stage Presence. Kemenangan bersejarah di Varna tersebut mengantarkan Gratia Choir melaju mulus sebagai finalis pada kompetisi paduan suara paling bergengsi di dunia, European Grand Prix for Choral Singing (EGP) 2026 di Maribor, Slovenia.",
                'order' => 2,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'section' => 'vision',
                'title' => 'Visi',
                'body' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.',
                'order' => 3,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'section' => 'mission',
                'title' => 'Misi',
                'body' => "1. Lorem ipsum dolor sit amet, consectetur adipiscing elit.\n2. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.\n3. Ut enim ad minim veniam, quis nostrud exercitation ullamco.",
                'order' => 4,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        Achievement::insert([
            [
                'title' => 'Lorem ipsum dolor sit amet',
                'year' => 2024,
                'description' => 'Consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
                'level' => 'nasional',
                'organizer' => 'Lorem Ipsum',
                'rank' => 'Juara 1',
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Consectetur adipiscing elit',
                'year' => 2025,
                'description' => 'Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
                'level' => 'internasional',
                'organizer' => 'Sed do eiusmod',
                'rank' => 'Gold Medal',
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Tempor incididunt ut labore',
                'year' => 2025,
                'description' => 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.',
                'level' => 'nasional',
                'organizer' => 'Ut enim ad minim',
                'rank' => 'Juara 2',
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Quis nostrud exercitation ullamco',
                'year' => 2026,
                'description' => 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore.',
                'level' => 'internasional',
                'organizer' => 'International Choral Committee',
                'rank' => 'Grand Prix Winner',
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        Milestone::insert([
            [
                'year' => 2018,
                'title' => 'Lorem ipsum',
                'order' => 1,
                'description' => 'Dolor sit amet, consectetur adipiscing elit.',
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'year' => 2020,
                'title' => 'Dolor sit',
                'order' => 2,
                'description' => 'Sed do eiusmod tempor incididunt ut labore et dolore.',
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'year' => 2023,
                'title' => 'Amet elit',
                'order' => 3,
                'description' => 'Ut enim ad minim veniam, quis nostrud exercitation.',
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'year' => 2026,
                'title' => 'Duis aute irure',
                'order' => 4,
                'description' => 'Duis aute irure dolor in reprehenderit in voluptate.',
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Struktur organisasi (tree, satu periode aktif)
        $pembina = OrgMember::create([
            'name' => 'Lorem Ipsum',
            'position' => 'Pembina',
            'order' => 1,
            'is_published' => true,
        ]);

        $ketua = OrgMember::create([
            'parent_id' => $pembina->id,
            'name' => 'Dolor Amet',
            'position' => 'Ketua',
            'order' => 1,
            'is_published' => true,
        ]);

        OrgMember::create([
            'parent_id' => $ketua->id,
            'name' => 'Lorem Ipsum',
            'position' => 'Sekretaris',
            'order' => 1,
            'is_published' => true,
        ]);

        OrgMember::create([
            'parent_id' => $ketua->id,
            'name' => 'Dolor Sit',
            'position' => 'Bendahara',
            'order' => 2,
            'is_published' => true,
        ]);

        $wakil = OrgMember::create([
            'parent_id' => $ketua->id,
            'name' => 'Amet Elit',
            'position' => 'Wakil Ketua',
            'order' => 3,
            'is_published' => true,
        ]);

        OrgMember::create([
            'parent_id' => $wakil->id,
            'name' => 'Lorem Ipsum',
            'position' => 'Divisi A',
            'order' => 1,
            'is_published' => true,
        ]);

        OrgMember::create([
            'parent_id' => $wakil->id,
            'name' => 'Lorem Ipsum',
            'position' => 'Divisi B',
            'order' => 2,
            'is_published' => true,
        ]);

        OrgMember::create([
            'parent_id' => $wakil->id,
            'name' => 'Lorem Ipsum',
            'position' => 'Divisi C',
            'order' => 3,
            'is_published' => true,
        ]);

        OrgMember::create([
            'parent_id' => $wakil->id,
            'name' => 'Lorem Ipsum',
            'position' => 'Divisi D',
            'order' => 4,
            'is_published' => true,
        ]);

        ContactPerson::insert([
            [
                'name' => 'Thea Atra Vania',
                'position' => 'Ketua Umum',
                'whatsapp' => '+6285117300395',
                'email' => 'thea.vania@student.unika.ac.id',
                'order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Divisi Humas & Hubungan Luar',
                'position' => 'Humas & Kerjasama',
                'whatsapp' => '+6285117300395',
                'email' => 'gratiachoir@unika.ac.id',
                'order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Gallery Items (Photos and Video sample)
        GalleryItem::insert([
            [
                'title' => 'Konser Tahunan Gratia Choir',
                'type' => 'video',
                'category' => 'Konser',
                'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'is_featured' => true,
                'order' => 1,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Penampilan Kompetisi Internasional',
                'type' => 'video',
                'category' => 'Kompetisi',
                'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'is_featured' => true,
                'order' => 2,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Latihan Rutin Sesi Vokal',
                'type' => 'photo',
                'category' => 'Latihan',
                'youtube_url' => null,
                'is_featured' => false,
                'order' => 3,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Behind The Scenes Gladi Resik',
                'type' => 'photo',
                'category' => 'Behind the Scenes',
                'youtube_url' => null,
                'is_featured' => false,
                'order' => 4,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

