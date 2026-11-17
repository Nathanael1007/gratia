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
                'body' => "Gratia Choir merupakan Unit Kegiatan Mahasiswa (UKM) Paduan Suara Mahasiswa dari Universitas Katolik Soegijapranata (Soegijapranata Catholic University / SCU) Semarang. Jejak historis kelompok paduan suara ini telah berakar kokoh sejak awal berdirinya universitas pada tahun 1982. Sepanjang kurun waktu 1982 hingga 1990, gita harmoni telah menggema di lingkungan kampus melalui kegiatan bernyanyi bersama yang konsisten mengisi berbagai agenda akademis dan perayaan universitas, kendati kala itu belum bernaung di bawah nama resmi.\n\nTitik tolak bersejarah ditandai pada tahun 1991 ketika kelompok paduan suara ini secara resmi menyandang nama Gratia Choir. Diambil dari bahasa Latin, kata \"Gratia\" merefleksikan makna mendalam akan \"Rahmat dan Kasih Karunia\". Menjiwai nama tersebut, Gratia Choir senantiasa mengusung moto abadi \"Singing for His Grace\"—sebuah panggilan spiritual untuk mempersembahkan keindahan harmoni vokal demi kemuliaan Sang Pencipta.\n\nPada masa-masa awalnya, tata kelola Gratia Choir bernaung langsung di bawah arahan Pembantu Rektor III Bidang Kemahasiswaan. Seiring bertumbuhnya minat mahasiswa serta kematangan organisasi yang kian teruji, Gratia Choir resmi dikukuhkan sebagai Unit Kegiatan Mahasiswa (UKM) mandiri pada tahun 1995.\n\nSebagai wahana pembinaan bakat seni vokal dan karakter, Gratia Choir menjunjung tinggi nilai keberagaman serta inklusivitas sejati. Pintu keanggotaan terbuka luas bagi seluruh mahasiswa aktif Unika Soegijapranata dari beragam latar belakang keyakinan, suku, budaya, maupun disiplin ilmu. Di panggung internal kampus, Gratia Choir mengemban peran penting dalam melayani perayaan Ekaristi mingguan universitas serta mengiringi upacara wisuda dengan penuh khidmat.\n\nDari waktu ke waktu, reputasi Gratia Choir terus melesat di panggung musik internasional. Rekam jejak prestisius mereka terukir di berbagai belahan dunia: mulai dari Singapura (2016), panggung Rimini dan Florence di Italia (2017), Barcelona di Spanyol dan Praha di Ceko (2019), hingga Latvia dan Perugia di Italia (2023).\n\nPuncak pencapaian monumental berhasil diraih pada September 2025. Di bawah kepemimpinan artistik konduktor Alfonso Andika Wiratma, Gratia Choir sukses dinobatkan sebagai Grand Prix Winner pada kompetisi bergengsi 43rd International Choir Competition Prof. Georgi Dimitrov di Varna, Bulgaria. Kemenangan bersejarah tersebut menganugerahkan tiket emas menuju puncak tertinggi kompetisi paduan suara dunia: Grand Final European Grand Prix for Choral Singing (EGP) 2026. Pada 18 April 2026 di Maribor, Slovenia, Gratia Choir berdiri sejajar dengan lima paduan suara juara terbaik dunia lainnya sebagai satu-satunya perwakilan dari Indonesia dan benua Asia.\n\nMelalui setiap nada yang dilantunkan, Gratia Choir terus berdedikasi menjadi ruang bertumbuh bagi talenta muda, mempersembahkan karya terbaik bagi Tuhan, serta mengharumkan nama almamater dan Indonesia di kancah global.",
                'order' => 1,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'section' => 'profile',
                'title' => 'Profil Singkat',
                'body' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.',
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
                'name' => 'Lorem Ipsum',
                'position' => 'Ketua',
                'whatsapp' => '081234567890',
                'email' => 'lorem@example.com',
                'order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dolor Amet',
                'position' => 'Humas',
                'whatsapp' => '081234567891',
                'email' => 'dolor@example.com',
                'order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Amet Elit',
                'position' => 'Sekretaris',
                'whatsapp' => '081234567892',
                'email' => 'sekretaris@example.com',
                'order' => 3,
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

