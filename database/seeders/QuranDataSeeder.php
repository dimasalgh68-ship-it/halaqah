<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Juz;
use App\Models\Surah;

class QuranDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed Juz data (1-30)
        for ($i = 1; $i <= 30; $i++) {
            Juz::updateOrCreate(
                ['number' => $i],
                [
                    'name_arabic' => "الجزء {$i}",
                    'name_latin' => "Juz {$i}",
                ]
            );
        }

        // Seed Surah data (114 surahs)
        $surahs = [
            ['number' => 1, 'name_arabic' => 'الفاتحة', 'name_latin' => 'Al-Fatihah', 'name_translation' => 'Pembukaan', 'ayat_count' => 7, 'revelation_place' => 'Makkah', 'juz_id' => 1],
            ['number' => 2, 'name_arabic' => 'البقرة', 'name_latin' => 'Al-Baqarah', 'name_translation' => 'Sapi Betina', 'ayat_count' => 286, 'revelation_place' => 'Madinah', 'juz_id' => 1],
            ['number' => 3, 'name_arabic' => 'آل عمران', 'name_latin' => 'Ali \'Imran', 'name_translation' => 'Keluarga Imran', 'ayat_count' => 200, 'revelation_place' => 'Madinah', 'juz_id' => 3],
            ['number' => 4, 'name_arabic' => 'النساء', 'name_latin' => 'An-Nisa\'', 'name_translation' => 'Wanita', 'ayat_count' => 176, 'revelation_place' => 'Madinah', 'juz_id' => 4],
            ['number' => 5, 'name_arabic' => 'المائدة', 'name_latin' => 'Al-Ma\'idah', 'name_translation' => 'Hidangan', 'ayat_count' => 120, 'revelation_place' => 'Madinah', 'juz_id' => 6],
            ['number' => 6, 'name_arabic' => 'الأنعام', 'name_latin' => 'Al-An\'am', 'name_translation' => 'Binatang Ternak', 'ayat_count' => 165, 'revelation_place' => 'Makkah', 'juz_id' => 7],
            ['number' => 7, 'name_arabic' => 'الأعراف', 'name_latin' => 'Al-A\'raf', 'name_translation' => 'Tempat Tertinggi', 'ayat_count' => 206, 'revelation_place' => 'Makkah', 'juz_id' => 8],
            ['number' => 8, 'name_arabic' => 'الأنفal', 'name_latin' => 'Al-Anfal', 'name_translation' => 'Harta Rampasan Perang', 'ayat_count' => 75, 'revelation_place' => 'Madinah', 'juz_id' => 9],
            ['number' => 9, 'name_arabic' => 'التوبة', 'name_latin' => 'At-Taubah', 'name_translation' => 'Pengampunan', 'ayat_count' => 129, 'revelation_place' => 'Madinah', 'juz_id' => 10],
            ['number' => 10, 'name_arabic' => 'يونس', 'name_latin' => 'Yunus', 'name_translation' => 'Nabi Yunus', 'ayat_count' => 109, 'revelation_place' => 'Makkah', 'juz_id' => 11],
            ['number' => 11, 'name_arabic' => 'هود', 'name_latin' => 'Hud', 'name_translation' => 'Nabi Hud', 'ayat_count' => 123, 'revelation_place' => 'Makkah', 'juz_id' => 11],
            ['number' => 12, 'name_arabic' => 'يوسف', 'name_latin' => 'Yusuf', 'name_translation' => 'Nabi Yusuf', 'ayat_count' => 111, 'revelation_place' => 'Makkah', 'juz_id' => 12],
            ['number' => 13, 'name_arabic' => 'الرعد', 'name_latin' => 'Ar-Ra\'d', 'name_translation' => 'Guruh', 'ayat_count' => 43, 'revelation_place' => 'Madinah', 'juz_id' => 13],
            ['number' => 14, 'name_arabic' => 'ابراهيم', 'name_latin' => 'Ibrahim', 'name_translation' => 'Nabi Ibrahim', 'ayat_count' => 52, 'revelation_place' => 'Makkah', 'juz_id' => 13],
            ['number' => 15, 'name_arabic' => 'الحجر', 'name_latin' => 'Al-Hijr', 'name_translation' => 'Gunung Hijr', 'ayat_count' => 99, 'revelation_place' => 'Makkah', 'juz_id' => 14],
            ['number' => 16, 'name_arabic' => 'النحل', 'name_latin' => 'An-Nahl', 'name_translation' => 'Lebah', 'ayat_count' => 128, 'revelation_place' => 'Makkah', 'juz_id' => 14],
            ['number' => 17, 'name_arabic' => 'الإسراء', 'name_latin' => 'Al-Isra\'', 'name_translation' => 'Perjalanan Malam', 'ayat_count' => 111, 'revelation_place' => 'Makkah', 'juz_id' => 15],
            ['number' => 18, 'name_arabic' => 'الكهف', 'name_latin' => 'Al-Kahf', 'name_translation' => 'Gua', 'ayat_count' => 110, 'revelation_place' => 'Makkah', 'juz_id' => 15],
            ['number' => 19, 'name_arabic' => 'مريم', 'name_latin' => 'Maryam', 'name_translation' => 'Maryam', 'ayat_count' => 98, 'revelation_place' => 'Makkah', 'juz_id' => 16],
            ['number' => 20, 'name_arabic' => 'طه', 'name_latin' => 'Taha', 'name_translation' => 'Taha', 'ayat_count' => 135, 'revelation_place' => 'Makkah', 'juz_id' => 16],
            ['number' => 21, 'name_arabic' => 'الأنبياء', 'name_latin' => 'Al-Anbiya\'', 'name_translation' => 'Para Nabi', 'ayat_count' => 112, 'revelation_place' => 'Makkah', 'juz_id' => 17],
            ['number' => 22, 'name_arabic' => 'الحج', 'name_latin' => 'Al-Hajj', 'name_translation' => 'Haji', 'ayat_count' => 78, 'revelation_place' => 'Madinah', 'juz_id' => 17],
            ['number' => 23, 'name_arabic' => 'المؤمنون', 'name_latin' => 'Al-Mu\'minun', 'name_translation' => 'Orang-orang Mukmin', 'ayat_count' => 118, 'revelation_place' => 'Makkah', 'juz_id' => 18],
            ['number' => 24, 'name_arabic' => 'النور', 'name_latin' => 'An-Nur', 'name_translation' => 'Cahaya', 'ayat_count' => 64, 'revelation_place' => 'Madinah', 'juz_id' => 18],
            ['number' => 25, 'name_arabic' => 'الفرقان', 'name_latin' => 'Al-Furqan', 'name_translation' => 'Pembeda', 'ayat_count' => 77, 'revelation_place' => 'Makkah', 'juz_id' => 18],
            ['number' => 26, 'name_arabic' => 'الشعراء', 'name_latin' => 'Asy-Syu\'ara\'', 'name_translation' => 'Para Penyair', 'ayat_count' => 227, 'revelation_place' => 'Makkah', 'juz_id' => 19],
            ['number' => 27, 'name_arabic' => 'النمل', 'name_latin' => 'An-Naml', 'name_translation' => 'Semut', 'ayat_count' => 93, 'revelation_place' => 'Makkah', 'juz_id' => 19],
            ['number' => 28, 'name_arabic' => 'القصص', 'name_latin' => 'Al-Qasas', 'name_translation' => 'Kisah-kisah', 'ayat_count' => 88, 'revelation_place' => 'Makkah', 'juz_id' => 20],
            ['number' => 29, 'name_arabic' => 'العنكبوت', 'name_latin' => 'Al-\'Ankabut', 'name_translation' => 'Laba-laba', 'ayat_count' => 69, 'revelation_place' => 'Makkah', 'juz_id' => 20],
            ['number' => 30, 'name_arabic' => 'الروم', 'name_latin' => 'Ar-Rum', 'name_translation' => 'Bangsa Romawi', 'ayat_count' => 60, 'revelation_place' => 'Makkah', 'juz_id' => 21],
            ['number' => 31, 'name_arabic' => 'لقمان', 'name_latin' => 'Luqman', 'name_translation' => 'Luqman', 'ayat_count' => 34, 'revelation_place' => 'Makkah', 'juz_id' => 21],
            ['number' => 32, 'name_arabic' => 'السجدة', 'name_latin' => 'As-Sajdah', 'name_translation' => 'Sajdah', 'ayat_count' => 30, 'revelation_place' => 'Makkah', 'juz_id' => 21],
            ['number' => 33, 'name_arabic' => 'الأحزاب', 'name_latin' => 'Al-Ahzab', 'name_translation' => 'Golongan yang Bersekutu', 'ayat_count' => 73, 'revelation_place' => 'Madinah', 'juz_id' => 21],
            ['number' => 34, 'name_arabic' => 'سبإ', 'name_latin' => 'Saba\'', 'name_translation' => 'Kaum Saba\'', 'ayat_count' => 54, 'revelation_place' => 'Makkah', 'juz_id' => 22],
            ['number' => 35, 'name_arabic' => 'فاطر', 'name_latin' => 'Fatir', 'name_translation' => 'Pencipta', 'ayat_count' => 45, 'revelation_place' => 'Makkah', 'juz_id' => 22],
            ['number' => 36, 'name_arabic' => 'يس', 'name_latin' => 'Yasin', 'name_translation' => 'Yasin', 'ayat_count' => 83, 'revelation_place' => 'Makkah', 'juz_id' => 22],
            ['number' => 37, 'name_arabic' => 'الصافات', 'name_latin' => 'As-Saffat', 'name_translation' => 'Barisan-barisan', 'ayat_count' => 182, 'revelation_place' => 'Makkah', 'juz_id' => 23],
            ['number' => 38, 'name_arabic' => 'ص', 'name_latin' => 'Sad', 'name_translation' => 'Sad', 'ayat_count' => 88, 'revelation_place' => 'Makkah', 'juz_id' => 23],
            ['number' => 39, 'name_arabic' => 'الزمر', 'name_latin' => 'Az-Zumar', 'name_translation' => 'Rombongan', 'ayat_count' => 75, 'revelation_place' => 'Makkah', 'juz_id' => 23],
            ['number' => 40, 'name_arabic' => 'غافر', 'name_latin' => 'Ghafir', 'name_translation' => 'Yang Mengampuni', 'ayat_count' => 85, 'revelation_place' => 'Makkah', 'juz_id' => 24],
            ['number' => 41, 'name_arabic' => 'فصلت', 'name_latin' => 'Fussilat', 'name_translation' => 'Yang Dijelaskan', 'ayat_count' => 54, 'revelation_place' => 'Makkah', 'juz_id' => 24],
            ['number' => 42, 'name_arabic' => 'الشورى', 'name_latin' => 'Asy-Syura', 'name_translation' => 'Musyawarah', 'ayat_count' => 53, 'revelation_place' => 'Makkah', 'juz_id' => 25],
            ['number' => 43, 'name_arabic' => 'الزخرف', 'name_latin' => 'Az-Zukhruf', 'name_translation' => 'Perhiasan', 'ayat_count' => 89, 'revelation_place' => 'Makkah', 'juz_id' => 25],
            ['number' => 44, 'name_arabic' => 'الدخان', 'name_latin' => 'Ad-Dukhan', 'name_translation' => 'Kabut', 'ayat_count' => 59, 'revelation_place' => 'Makkah', 'juz_id' => 25],
            ['number' => 45, 'name_arabic' => 'الجاثية', 'name_latin' => 'Al-Jasiyah', 'name_translation' => 'Yang Bertekuk Lutut', 'ayat_count' => 37, 'revelation_place' => 'Makkah', 'juz_id' => 25],
            ['number' => 46, 'name_arabic' => 'الأحقاف', 'name_latin' => 'Al-Ahqaf', 'name_translation' => 'Bukit-bukit Pasir', 'ayat_count' => 35, 'revelation_place' => 'Makkah', 'juz_id' => 26],
            ['number' => 47, 'name_arabic' => 'محمد', 'name_latin' => 'Muhammad', 'name_translation' => 'Nabi Muhammad', 'ayat_count' => 38, 'revelation_place' => 'Madinah', 'juz_id' => 26],
            ['number' => 48, 'name_arabic' => 'الفتح', 'name_latin' => 'Al-Fath', 'name_translation' => 'Kemenangan', 'ayat_count' => 29, 'revelation_place' => 'Madinah', 'juz_id' => 26],
            ['number' => 49, 'name_arabic' => 'الحجرات', 'name_latin' => 'Al-Hujurat', 'name_translation' => 'Kamar-kamar', 'ayat_count' => 18, 'revelation_place' => 'Madinah', 'juz_id' => 26],
            ['number' => 50, 'name_arabic' => 'ق', 'name_latin' => 'Qaf', 'name_translation' => 'Qaf', 'ayat_count' => 45, 'revelation_place' => 'Makkah', 'juz_id' => 26],
            ['number' => 51, 'name_arabic' => 'الذاريات', 'name_latin' => 'Az-Zariyat', 'name_translation' => 'Angin yang Menerbangkan', 'ayat_count' => 60, 'revelation_place' => 'Makkah', 'juz_id' => 26],
            ['number' => 52, 'name_arabic' => 'الطور', 'name_latin' => 'At-Tur', 'name_translation' => 'Bukit Tursina', 'ayat_count' => 49, 'revelation_place' => 'Makkah', 'juz_id' => 27],
            ['number' => 53, 'name_arabic' => 'النجم', 'name_latin' => 'An-Najm', 'name_translation' => 'Bintang', 'ayat_count' => 62, 'revelation_place' => 'Makkah', 'juz_id' => 27],
            ['number' => 54, 'name_arabic' => 'القمر', 'name_latin' => 'Al-Qamar', 'name_translation' => 'Bulan', 'ayat_count' => 55, 'revelation_place' => 'Makkah', 'juz_id' => 27],
            ['number' => 55, 'name_arabic' => 'الرحمن', 'name_latin' => 'Ar-Rahman', 'name_translation' => 'Yang Maha Pengasih', 'ayat_count' => 78, 'revelation_place' => 'Madinah', 'juz_id' => 27],
            ['number' => 56, 'name_arabic' => 'الواقعة', 'name_latin' => 'Al-Waqi\'ah', 'name_translation' => 'Hari Kiamat', 'ayat_count' => 96, 'revelation_place' => 'Makkah', 'juz_id' => 27],
            ['number' => 57, 'name_arabic' => 'الحديد', 'name_latin' => 'Al-Hadid', 'name_translation' => 'Besi', 'ayat_count' => 29, 'revelation_place' => 'Madinah', 'juz_id' => 27],
            ['number' => 58, 'name_arabic' => 'المجادلة', 'name_latin' => 'Al-Mujadilah', 'name_translation' => 'Wanita yang Mengadu', 'ayat_count' => 22, 'revelation_place' => 'Madinah', 'juz_id' => 28],
            ['number' => 59, 'name_arabic' => 'الحشر', 'name_latin' => 'Al-Hasyr', 'name_translation' => 'Pengusiran', 'ayat_count' => 24, 'revelation_place' => 'Madinah', 'juz_id' => 28],
            ['number' => 60, 'name_arabic' => 'الممتحنة', 'name_latin' => 'Al-Mumtahanah', 'name_translation' => 'Wanita yang Diuji', 'ayat_count' => 13, 'revelation_place' => 'Madinah', 'juz_id' => 28],
            ['number' => 61, 'name_arabic' => 'الصف', 'name_latin' => 'As-Saff', 'name_translation' => 'Barisan', 'ayat_count' => 14, 'revelation_place' => 'Madinah', 'juz_id' => 28],
            ['number' => 62, 'name_arabic' => 'الجمعة', 'name_latin' => 'Al-Jumu\'ah', 'name_translation' => 'Jumat', 'ayat_count' => 11, 'revelation_place' => 'Madinah', 'juz_id' => 28],
            ['number' => 63, 'name_arabic' => 'المنافقون', 'name_latin' => 'Al-Munafiqun', 'name_translation' => 'Orang-orang Munafik', 'ayat_count' => 11, 'revelation_place' => 'Madinah', 'juz_id' => 28],
            ['number' => 64, 'name_arabic' => 'التغابن', 'name_latin' => 'At-Taghabun', 'name_translation' => 'Hari Dinampakkan Kesalahan', 'ayat_count' => 18, 'revelation_place' => 'Madinah', 'juz_id' => 28],
            ['number' => 65, 'name_arabic' => 'الطلاق', 'name_latin' => 'At-Talaq', 'name_translation' => 'Talak', 'ayat_count' => 12, 'revelation_place' => 'Madinah', 'juz_id' => 28],
            ['number' => 66, 'name_arabic' => 'التحريم', 'name_latin' => 'At-Tahrim', 'name_translation' => 'Pengharaman', 'ayat_count' => 12, 'revelation_place' => 'Madinah', 'juz_id' => 28],
            ['number' => 67, 'name_arabic' => 'الملك', 'name_latin' => 'Al-Mulk', 'name_translation' => 'Kerajaan', 'ayat_count' => 30, 'revelation_place' => 'Makkah', 'juz_id' => 29],
            ['number' => 68, 'name_arabic' => 'القلم', 'name_latin' => 'Al-Qalam', 'name_translation' => 'Pena', 'ayat_count' => 52, 'revelation_place' => 'Makkah', 'juz_id' => 29],
            ['number' => 69, 'name_arabic' => 'الحاقة', 'name_latin' => 'Al-Haqqah', 'name_translation' => 'Hari Kiamat', 'ayat_count' => 52, 'revelation_place' => 'Makkah', 'juz_id' => 29],
            ['number' => 70, 'name_arabic' => 'المعارج', 'name_latin' => 'Al-Ma\'arij', 'name_translation' => 'Tempat Naik', 'ayat_count' => 44, 'revelation_place' => 'Makkah', 'juz_id' => 29],
            ['number' => 71, 'name_arabic' => 'نوح', 'name_latin' => 'Nuh', 'name_translation' => 'Nabi Nuh', 'ayat_count' => 28, 'revelation_place' => 'Makkah', 'juz_id' => 29],
            ['number' => 72, 'name_arabic' => 'الجن', 'name_latin' => 'Al-Jinn', 'name_translation' => 'Jin', 'ayat_count' => 28, 'revelation_place' => 'Makkah', 'juz_id' => 29],
            ['number' => 73, 'name_arabic' => 'المزمل', 'name_latin' => 'Al-Muzzammil', 'name_translation' => 'Orang yang Berselimut', 'ayat_count' => 20, 'revelation_place' => 'Makkah', 'juz_id' => 29],
            ['number' => 74, 'name_arabic' => 'المدثر', 'name_latin' => 'Al-Muddassir', 'name_translation' => 'Orang yang Berkemul', 'ayat_count' => 56, 'revelation_place' => 'Makkah', 'juz_id' => 29],
            ['number' => 75, 'name_arabic' => 'القيامة', 'name_latin' => 'Al-Qiyamah', 'name_translation' => 'Hari Kiamat', 'ayat_count' => 40, 'revelation_place' => 'Makkah', 'juz_id' => 29],
            ['number' => 76, 'name_arabic' => 'الانسان', 'name_latin' => 'Al-Insan', 'name_translation' => 'Manusia', 'ayat_count' => 31, 'revelation_place' => 'Madinah', 'juz_id' => 29],
            ['number' => 77, 'name_arabic' => 'المرسلات', 'name_latin' => 'Al-Mursalat', 'name_translation' => 'Malaikat yang Diutus', 'ayat_count' => 50, 'revelation_place' => 'Makkah', 'juz_id' => 29],
            ['number' => 78, 'name_arabic' => 'النبإ', 'name_latin' => 'An-Naba\'', 'name_translation' => 'Berita Besar', 'ayat_count' => 40, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 79, 'name_arabic' => 'الناzعات', 'name_latin' => 'An-Nazi\'at', 'name_translation' => 'Malaikat yang Mencabut', 'ayat_count' => 46, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 80, 'name_arabic' => 'عبس', 'name_latin' => 'Abasa', 'name_translation' => 'Ia Bermuka Masam', 'ayat_count' => 42, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 81, 'name_arabic' => 'التكوير', 'name_latin' => 'At-Takwir', 'name_translation' => 'Menggulung', 'ayat_count' => 29, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 82, 'name_arabic' => 'الإنفطار', 'name_latin' => 'Al-Infitar', 'name_translation' => 'Terbelah', 'ayat_count' => 19, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 83, 'name_arabic' => 'المطففين', 'name_latin' => 'Al-Mutaffifin', 'name_translation' => 'Orang yang Curang', 'ayat_count' => 36, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 84, 'name_arabic' => 'الإنشقاق', 'name_latin' => 'Al-Insyiqaq', 'name_translation' => 'Terbelah', 'ayat_count' => 25, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 85, 'name_arabic' => 'البروج', 'name_latin' => 'Al-Buruj', 'name_translation' => 'Gugusan Bintang', 'ayat_count' => 22, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 86, 'name_arabic' => 'الطارق', 'name_latin' => 'At-Tariq', 'name_translation' => 'Yang Datang di Malam Hari', 'ayat_count' => 17, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 87, 'name_arabic' => 'الأعلى', 'name_latin' => 'Al-A\'la', 'name_translation' => 'Yang Paling Tinggi', 'ayat_count' => 19, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 88, 'name_arabic' => 'الغاشية', 'name_latin' => 'Al-Ghasyiyah', 'name_translation' => 'Hari Pembalasan', 'ayat_count' => 26, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 89, 'name_arabic' => 'الفجر', 'name_latin' => 'Al-Fajr', 'name_translation' => 'Fajar', 'ayat_count' => 30, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 90, 'name_arabic' => 'البلد', 'name_latin' => 'Al-Balad', 'name_translation' => 'Negeri', 'ayat_count' => 20, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 91, 'name_arabic' => 'الشمس', 'name_latin' => 'Asy-Syams', 'name_translation' => 'Matahari', 'ayat_count' => 15, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 92, 'name_arabic' => 'الليل', 'name_latin' => 'Al-Lail', 'name_translation' => 'Malam', 'ayat_count' => 21, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 93, 'name_arabic' => 'الضحى', 'name_latin' => 'Ad-Duha', 'name_translation' => 'Duha', 'ayat_count' => 11, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 94, 'name_arabic' => 'الشرح', 'name_latin' => 'Asy-Syarh', 'name_translation' => 'Kelapangan', 'ayat_count' => 8, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 95, 'name_arabic' => 'التين', 'name_latin' => 'At-Tin', 'name_translation' => 'Buah Tin', 'ayat_count' => 8, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 96, 'name_arabic' => 'العلق', 'name_latin' => 'Al-\'Alaq', 'name_translation' => 'Segumpal Darah', 'ayat_count' => 19, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 97, 'name_arabic' => 'القدر', 'name_latin' => 'Al-Qadr', 'name_translation' => 'Kemuliaan', 'ayat_count' => 5, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 98, 'name_arabic' => 'البينة', 'name_latin' => 'Al-Bayyinah', 'name_translation' => 'Bukti yang Nyata', 'ayat_count' => 8, 'revelation_place' => 'Madinah', 'juz_id' => 30],
            ['number' => 99, 'name_arabic' => 'الزلزلة', 'name_latin' => 'Az-Zalzalah', 'name_translation' => 'Kegoncangan', 'ayat_count' => 8, 'revelation_place' => 'Madinah', 'juz_id' => 30],
            ['number' => 100, 'name_arabic' => 'العاديات', 'name_latin' => 'Al-\'Adiyat', 'name_translation' => 'Kuda yang Berlari Kencang', 'ayat_count' => 11, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 101, 'name_arabic' => 'القارعة', 'name_latin' => 'Al-Qari\'ah', 'name_translation' => 'Hari Kiamat', 'ayat_count' => 11, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 102, 'name_arabic' => 'التكاثر', 'name_latin' => 'At-Takasur', 'name_translation' => 'Bermegah-megahan', 'ayat_count' => 8, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 103, 'name_arabic' => 'العصر', 'name_latin' => 'Al-\'Asr', 'name_translation' => 'Masa', 'ayat_count' => 3, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 104, 'name_arabic' => 'الهمزة', 'name_latin' => 'Al-Humazah', 'name_translation' => 'Pengumpat', 'ayat_count' => 9, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 105, 'name_arabic' => 'الفيل', 'name_latin' => 'Al-Fil', 'name_translation' => 'Gajah', 'ayat_count' => 5, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 106, 'name_arabic' => 'قريش', 'name_latin' => 'Quraisy', 'name_translation' => 'Suku Quraisy', 'ayat_count' => 4, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 107, 'name_arabic' => 'الماعون', 'name_latin' => 'Al-Ma\'un', 'name_translation' => 'Barang-barang yang Berguna', 'ayat_count' => 7, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 108, 'name_arabic' => 'الkoثر', 'name_latin' => 'Al-Kausar', 'name_translation' => 'Nikmat yang Berlimpah', 'ayat_count' => 3, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 109, 'name_arabic' => 'الكافرون', 'name_latin' => 'Al-Kafirun', 'name_translation' => 'Orang-orang Kafir', 'ayat_count' => 6, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 110, 'name_arabic' => 'النصر', 'name_latin' => 'An-Nasr', 'name_translation' => 'Pertolongan', 'ayat_count' => 3, 'revelation_place' => 'Madinah', 'juz_id' => 30],
            ['number' => 111, 'name_arabic' => 'المسد', 'name_latin' => 'Al-Masad', 'name_translation' => 'Api yang Bergejolak', 'ayat_count' => 5, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 112, 'name_arabic' => 'الإخلاص', 'name_latin' => 'Al-Ikhlas', 'name_translation' => 'Ikhlas', 'ayat_count' => 4, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 113, 'name_arabic' => 'الفلق', 'name_latin' => 'Al-Falaq', 'name_translation' => 'Waktu Subuh', 'ayat_count' => 5, 'revelation_place' => 'Makkah', 'juz_id' => 30],
            ['number' => 114, 'name_arabic' => 'الناس', 'name_latin' => 'An-Nas', 'name_translation' => 'Manusia', 'ayat_count' => 6, 'revelation_place' => 'Makkah', 'juz_id' => 30],
        ];

        foreach ($surahs as $surah) {
            Surah::updateOrCreate(
                ['number' => $surah['number']],
                $surah
            );
        }

        $this->command->info('Quran data seeded successfully!');
    }
}
