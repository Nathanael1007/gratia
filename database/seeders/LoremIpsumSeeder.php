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
            ['key' => 'youtube', 'value' => 'https://www.youtube.com/@gratiachoir1991', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'address', 'value' => 'Universitas Katolik Soegijapranata, Jl. Pawiyatan Luhur IV/1, Bendan Dhuwur, Semarang', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'maps_url', 'value' => 'https://maps.app.goo.gl/eqiMsU9sfngkr9ow7', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'maps_embed', 'value' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3959.839801831853!2d110.4026815!3d-7.0260944!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e708b9845c9acc3%3A0xaa82f4dab3bcca0e!2sUnika%20Soegijapranata!5e0!3m2!1sid!2sid!4v1711000000000!5m2!1sid!2sid', 'created_at' => now(), 'updated_at' => now()],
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
                'body' => 'Menjadikan Gratia Choir sebagai organisasi paduan suara yang unggul dalam musikalitas serta menjadi ruang yang sehat dan suportif bagi dinamika perkembangan setiap anggotanya.',
                'order' => 3,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'section' => 'mission',
                'title' => 'Misi',
                'body' => "1. Mengembangkan kualitas vokal dan musikalitas\n2. Menciptakan lingkungan nyaman dan suportif\n3. Membangun kerja sama tim yang komunikatif",
                'order' => 4,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        Achievement::insert([
            [
                'title' => 'European Grand Prix for Choral Singing (EGP) 2026',
                'year' => 2026,
                'description' => "Finalist European Grand Prix 2026 in Maribor, Slovenia",
                'level' => 'internasional',
                'organizer' => 'Maribor, Slovenia',
                'rank' => 'Finalist European Grand Prix 2026',
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => '43rd International Choir Competition Prof. Georgi Dimitrov',
                'year' => 2025,
                'description' => "• 2nd Place in the Men & Womens Choirs Category\n• First Place Ex Aequo in the Mixed Choirs Category\n• Special Award for The Choir with The Brightest Stage Presence\n• GRAND PRIX WINNER VARNA 2025",
                'level' => 'internasional',
                'organizer' => 'Varna, Bulgaria',
                'rank' => 'GRAND PRIX WINNER VARNA 2025',
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => '4th Voices for Peace Festival',
                'year' => 2023,
                'description' => "• Winner of Category A1 - Choirs of mixed voices Difficulty Level I, a cappella\n• Winner of Category C2 - Chamber Choirs and Vocal Ensembles of equal voices, a cappella\n• 2nd Place in Category F - Folklore",
                'level' => 'internasional',
                'organizer' => 'Perugia, Italia',
                'rank' => 'Winner Category A1 & C2',
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Praga Cantat International Choir Festival',
                'year' => 2019,
                'description' => "• 1st Place of Category B (Female Choir) Gold Band\n• 1st Place of Category F (Folklore) Gold Band\n• 2nd Place of Category D (Young Choir) Gold Band\n• Finalist of Grandprix Round\n• Special Prize for Best Conductor",
                'level' => 'internasional',
                'organizer' => 'Praha, Republik Ceko',
                'rank' => '1st Place Category B & F (Gold Band)',
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Canta Al Mar - Festival Coral International',
                'year' => 2019,
                'description' => "• 1st Place of Category F (Folklore)\n• 1st Place of Category B2 (Difficulty Level III - Equal Voices)\n• 2nd Place of Category S (Musica Sacra)",
                'level' => 'internasional',
                'organizer' => 'Calella / Barcelona, Spanyol',
                'rank' => '1st Place Category F & B2',
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'The 1st Andrea Del Ferroccio International Choral Festival',
                'year' => 2017,
                'description' => "• Gold Diploma Level 1 kategori Sacred Music (3rd place winner)\n• Special Prize for Best Performance of Italian Composer's\n• 2nd Place of Grand Prix Competition",
                'level' => 'internasional',
                'organizer' => 'Italia',
                'rank' => '2nd Place of Grand Prix & Gold Diploma',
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

        // Struktur organisasi dikelola melalui bagan resmi Gratia Choir
        // dan dapat dikonfigurasi melalui Filament Admin Panel (/admin/org-members)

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
                'email' => 'gratiachoir@gmail.com',
                'order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Gallery Items (Photos and 12 official YouTube videos ordered by performance year)
        GalleryItem::insert([
            [
                'title' => 'Don’t Stop Me Now (Queen)',
                'type' => 'video',
                'category' => '2026 • Konser EVERMORE 35th',
                'youtube_url' => 'https://youtu.be/LEnaVQB81gA',
                'is_featured' => true,
                'order' => 1,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'European Grand Prix For Choral Singing (EGP)',
                'type' => 'video',
                'category' => '2026 • Finalis 36th EGP Maribor, Slovenia',
                'youtube_url' => 'https://youtu.be/bMJZ0lGwW0s',
                'is_featured' => true,
                'order' => 2,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Father Thunder / Pērkontēvs (Laura Jēkabsone)',
                'type' => 'video',
                'category' => '2024 • 6th PICF Jakarta',
                'youtube_url' => 'https://youtu.be/8ccVhGYXheI',
                'is_featured' => true,
                'order' => 3,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Cikala Le Pong-Pong (Arr. Ken Steven)',
                'type' => 'video',
                'category' => '2023 • Pre-Competition Goes to Europe',
                'youtube_url' => 'https://youtu.be/cY-8gB1zxuc',
                'is_featured' => true,
                'order' => 4,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Malin (Bagus S. Utomo)',
                'type' => 'video',
                'category' => '2023 • Pre-Competition Goes to Europe',
                'youtube_url' => 'https://youtu.be/vkxZRmUaTqo',
                'is_featured' => true,
                'order' => 5,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Māte Saule (Pēteris Vasks)',
                'type' => 'video',
                'category' => '2022 • 11th Bali ICF',
                'youtube_url' => 'https://youtu.be/QiriknqKYKE',
                'is_featured' => true,
                'order' => 6,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Domine Deus Meus (Gyöngyösi)',
                'type' => 'video',
                'category' => '2019 • 33rd Praga Cantat, Ceko',
                'youtube_url' => 'https://youtu.be/ftQPW3MCbo8',
                'is_featured' => true,
                'order' => 7,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Crucifixus (Antonio Lotti)',
                'type' => 'video',
                'category' => '2019 • 33rd Praga Cantat, Ceko',
                'youtube_url' => 'https://youtu.be/hafRhcy4a2E',
                'is_featured' => true,
                'order' => 8,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Aglepta (Arne Mellnäs)',
                'type' => 'video',
                'category' => '2019 • 8th Canta Al Mar, Spanyol',
                'youtube_url' => 'https://youtu.be/7N2dZAEUHH8',
                'is_featured' => true,
                'order' => 9,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Māte Saule (Pēteris Vasks)',
                'type' => 'video',
                'category' => '2017 • Rimini ICC, Italia',
                'youtube_url' => 'https://youtu.be/uQ8BlRVFASE',
                'is_featured' => true,
                'order' => 10,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Yamko Rambe Yamko (Arr. Agustinus Bambang Jusana)',
                'type' => 'video',
                'category' => '2017 • Rimini ICC, Italia',
                'youtube_url' => 'https://youtu.be/kCT-UIt65r8',
                'is_featured' => true,
                'order' => 11,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Ave Verum Corpus (William Byrd)',
                'type' => 'video',
                'category' => '2017 • Andrea del Verrocchio Festival, Italia',
                'youtube_url' => 'https://youtu.be/jzolOfo4r1w',
                'is_featured' => true,
                'order' => 12,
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
                'order' => 13,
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
                'order' => 14,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

