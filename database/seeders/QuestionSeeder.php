<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Question;
use App\Models\Subject;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = Subject::all()->keyBy('name');

        /*
        |--------------------------------------------------------------------------
        | 450 SOAL
        | Bahasa Indonesia = 150
        | IPA               = 150
        | Matematika        = 150
        |--------------------------------------------------------------------------
        */

        $bahasaIndonesia = [
            [
                'question' => 'Sinonim kata \'cerdas\' adalah ...',
                'options' => [
                    'A' => 'lemah',
                    'B' => 'bodoh',
                    'C' => 'pandai',
                    'D' => 'malas',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Sinonim kata \'indah\' adalah ...',
                'options' => [
                    'A' => 'kotor',
                    'B' => 'kasar',
                    'C' => 'buruk',
                    'D' => 'elok',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Sinonim kata \'rajin\' adalah ...',
                'options' => [
                    'A' => 'malas',
                    'B' => 'lambat',
                    'C' => 'tekun',
                    'D' => 'lemah',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Sinonim kata \'senang\' adalah ...',
                'options' => [
                    'A' => 'marah',
                    'B' => 'sedih',
                    'C' => 'gembira',
                    'D' => 'takut',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Sinonim kata \'cepat\' adalah ...',
                'options' => [
                    'A' => 'jauh',
                    'B' => 'lambat',
                    'C' => 'lekas',
                    'D' => 'diam',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Sinonim kata \'besar\' adalah ...',
                'options' => [
                    'A' => 'sempit',
                    'B' => 'kecil',
                    'C' => 'raksasa',
                    'D' => 'pendek',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Sinonim kata \'pandai\' adalah ...',
                'options' => [
                    'A' => 'malas',
                    'B' => 'lamban',
                    'C' => 'bodoh',
                    'D' => 'cerdas',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Sinonim kata \'induk\' adalah ...',
                'options' => [
                    'A' => 'ibu',
                    'B' => 'teman',
                    'C' => 'anak',
                    'D' => 'adik',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Sinonim kata \'hemat\' adalah ...',
                'options' => [
                    'A' => 'boros',
                    'B' => 'lemah',
                    'C' => 'mahal',
                    'D' => 'irit',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Sinonim kata \'sulit\' adalah ...',
                'options' => [
                    'A' => 'cepat',
                    'B' => 'sukar',
                    'C' => 'mudah',
                    'D' => 'ringan',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Sinonim kata \'bahagia\' adalah ...',
                'options' => [
                    'A' => 'gembira',
                    'B' => 'cemas',
                    'C' => 'kecewa',
                    'D' => 'sedih',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Sinonim kata \'abadi\' adalah ...',
                'options' => [
                    'A' => 'singkat',
                    'B' => 'sebentar',
                    'C' => 'sementara',
                    'D' => 'kekal',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Sinonim kata \'cerita\' adalah ...',
                'options' => [
                    'A' => 'gambar',
                    'B' => 'angka',
                    'C' => 'kisah',
                    'D' => 'rumus',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Sinonim kata \'izin\' adalah ...',
                'options' => [
                    'A' => 'hukuman',
                    'B' => 'larangan',
                    'C' => 'teguran',
                    'D' => 'persetujuan',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Sinonim kata \'tujuan\' adalah ...',
                'options' => [
                    'A' => 'hambatan',
                    'B' => 'jalan',
                    'C' => 'awal',
                    'D' => 'sasaran',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Antonim kata \'tinggi\' adalah ...',
                'options' => [
                    'A' => 'panjang',
                    'B' => 'rendah',
                    'C' => 'besar',
                    'D' => 'luas',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Antonim kata \'rajin\' adalah ...',
                'options' => [
                    'A' => 'giat',
                    'B' => 'tekun',
                    'C' => 'malas',
                    'D' => 'aktif',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Antonim kata \'panjang\' adalah ...',
                'options' => [
                    'A' => 'tinggi',
                    'B' => 'pendek',
                    'C' => 'lebar',
                    'D' => 'besar',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Antonim kata \'besar\' adalah ...',
                'options' => [
                    'A' => 'panjang',
                    'B' => 'kecil',
                    'C' => 'luas',
                    'D' => 'tinggi',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Antonim kata \'panas\' adalah ...',
                'options' => [
                    'A' => 'terik',
                    'B' => 'dingin',
                    'C' => 'cerah',
                    'D' => 'hangat',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Antonim kata \'siang\' adalah ...',
                'options' => [
                    'A' => 'malam',
                    'B' => 'pagi',
                    'C' => 'sore',
                    'D' => 'subuh',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Antonim kata \'maju\' adalah ...',
                'options' => [
                    'A' => 'jalan',
                    'B' => 'lari',
                    'C' => 'mundur',
                    'D' => 'bergerak',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Antonim kata \'cepat\' adalah ...',
                'options' => [
                    'A' => 'gesit',
                    'B' => 'sigap',
                    'C' => 'lambat',
                    'D' => 'lekas',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Antonim kata \'kaya\' adalah ...',
                'options' => [
                    'A' => 'sejahtera',
                    'B' => 'miskin',
                    'C' => 'berada',
                    'D' => 'makmur',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Antonim kata \'kuat\' adalah ...',
                'options' => [
                    'A' => 'lemah',
                    'B' => 'tegar',
                    'C' => 'kokoh',
                    'D' => 'tangguh',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Antonim kata \'terang\' adalah ...',
                'options' => [
                    'A' => 'cerah',
                    'B' => 'putih',
                    'C' => 'gelap',
                    'D' => 'bersinar',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Antonim kata \'jujur\' adalah ...',
                'options' => [
                    'A' => 'tulus',
                    'B' => 'bohong',
                    'C' => 'benar',
                    'D' => 'lurus',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Antonim kata \'ramai\' adalah ...',
                'options' => [
                    'A' => 'meriah',
                    'B' => 'sepi',
                    'C' => 'riuh',
                    'D' => 'padat',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Antonim kata \'bersih\' adalah ...',
                'options' => [
                    'A' => 'kotor',
                    'B' => 'wangi',
                    'C' => 'rapi',
                    'D' => 'sehat',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Antonim kata \'mudah\' adalah ...',
                'options' => [
                    'A' => 'sulit',
                    'B' => 'lancar',
                    'C' => 'ringan',
                    'D' => 'gampang',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Kata baku dari \'aktifitas\' adalah ...',
                'options' => [
                    'A' => 'aktifitaz',
                    'B' => 'aktifitas',
                    'C' => 'aktivitas',
                    'D' => 'aktivitaas',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Kata baku dari \'ijin\' adalah ...',
                'options' => [
                    'A' => 'ijien',
                    'B' => 'izjin',
                    'C' => 'izin',
                    'D' => 'ijin',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Kata baku dari \'apotik\' adalah ...',
                'options' => [
                    'A' => 'apoteg',
                    'B' => 'apotik',
                    'C' => 'apotek',
                    'D' => 'apoteq',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Kata baku dari \'nasehat\' adalah ...',
                'options' => [
                    'A' => 'nasihatt',
                    'B' => 'nasihat',
                    'C' => 'nasehat',
                    'D' => 'nasi hat',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Kata baku dari \'jaman\' adalah ...',
                'options' => [
                    'A' => 'jaman',
                    'B' => 'jamman',
                    'C' => 'zaman',
                    'D' => 'dzaman',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Kata baku dari \'praktek\' adalah ...',
                'options' => [
                    'A' => 'praktik',
                    'B' => 'prakteg',
                    'C' => 'praktek',
                    'D' => 'praktiek',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Kata baku dari \'resiko\' adalah ...',
                'options' => [
                    'A' => 'risiko',
                    'B' => 'resikho',
                    'C' => 'riskho',
                    'D' => 'resiko',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Kata baku dari \'kwalitas\' adalah ...',
                'options' => [
                    'A' => 'qualitas',
                    'B' => 'kwalitas',
                    'C' => 'kualitas',
                    'D' => 'kualitaz',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Penulisan kata depan yang tepat adalah ...',
                'options' => [
                    'A' => 'di-rumah',
                    'B' => 'diRumah',
                    'C' => 'di rumah',
                    'D' => 'dirumah',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Penulisan kata depan yang tepat adalah ...',
                'options' => [
                    'A' => 'kesekolah',
                    'B' => 'keSekolah',
                    'C' => 'ke sekolah',
                    'D' => 'ke-sekolah',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Penulisan kata ulang yang tepat adalah ...',
                'options' => [
                    'A' => 'anak2',
                    'B' => 'anak anak',
                    'C' => 'anak--anak',
                    'D' => 'anak-anak',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Penulisan nama hari yang benar adalah ...',
                'options' => [
                    'A' => 'senin',
                    'B' => 'SENIN',
                    'C' => 'Senin',
                    'D' => 'seNin',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Penulisan nama bulan yang benar adalah ...',
                'options' => [
                    'A' => 'januari',
                    'B' => 'Januari',
                    'C' => 'janUari',
                    'D' => 'JANUARI',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Penulisan nama kota yang tepat adalah ...',
                'options' => [
                    'A' => 'MEDAN',
                    'B' => 'medan',
                    'C' => 'Medan',
                    'D' => 'meDan',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Kalimat efektif yang tepat adalah ...',
                'options' => [
                    'A' => 'Para siswa semuanya sedang belajar bersama-sama.',
                    'B' => 'Para siswa sedang belajar.',
                    'C' => 'Semua para siswa sedang belajar.',
                    'D' => 'Para siswa-siswa sedang belajar.',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Paragraf dengan ide pokok di awal disebut paragraf ...',
                'options' => [
                    'A' => 'deduktif',
                    'B' => 'induktif',
                    'C' => 'campuran',
                    'D' => 'naratif',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Paragraf dengan ide pokok di akhir disebut paragraf ...',
                'options' => [
                    'A' => 'deduktif',
                    'B' => 'deskriptif',
                    'C' => 'induktif',
                    'D' => 'campuran',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Gagasan utama dalam paragraf disebut ...',
                'options' => [
                    'A' => 'contoh',
                    'B' => 'kalimat penjelas',
                    'C' => 'ide pokok',
                    'D' => 'judul',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Kalimat yang menjelaskan ide pokok disebut ...',
                'options' => [
                    'A' => 'kalimat utama',
                    'B' => 'judul',
                    'C' => 'kalimat tanya',
                    'D' => 'kalimat penjelas',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Teks yang menggambarkan objek secara rinci disebut ...',
                'options' => [
                    'A' => 'deskripsi',
                    'B' => 'persuasi',
                    'C' => 'narasi',
                    'D' => 'eksposisi',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Teks yang menceritakan rangkaian peristiwa disebut ...',
                'options' => [
                    'A' => 'deskripsi',
                    'B' => 'persuasi',
                    'C' => 'eksposisi',
                    'D' => 'narasi',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Teks yang bertujuan memberikan informasi disebut ...',
                'options' => [
                    'A' => 'cerpen',
                    'B' => 'drama',
                    'C' => 'puisi',
                    'D' => 'eksposisi',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Teks yang bertujuan memengaruhi pembaca disebut ...',
                'options' => [
                    'A' => 'narasi',
                    'B' => 'laporan',
                    'C' => 'persuasi',
                    'D' => 'deskripsi',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Ringkasan harus memuat ...',
                'options' => [
                    'A' => 'kata sulit saja',
                    'B' => 'semua kalimat',
                    'C' => 'inti informasi',
                    'D' => 'judul saja',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Informasi yang benar-benar terjadi disebut ...',
                'options' => [
                    'A' => 'fakta',
                    'B' => 'pendapat',
                    'C' => 'opini',
                    'D' => 'dugaan',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Pernyataan berdasarkan pendapat seseorang disebut ...',
                'options' => [
                    'A' => 'fakta',
                    'B' => 'bukti',
                    'C' => 'data',
                    'D' => 'opini',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Berita sebaiknya disampaikan secara ...',
                'options' => [
                    'A' => 'objektif',
                    'B' => 'mengada-ada',
                    'C' => 'tidak jelas',
                    'D' => 'berlebihan',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Gabungan unsur What, Who, Where, When, Why, How disebut ...',
                'options' => [
                    'A' => '6H',
                    'B' => '4W',
                    'C' => '3W',
                    'D' => '5W+1H',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Tujuan membaca judul sebelum isi teks adalah ...',
                'options' => [
                    'A' => 'menghafal semua kata',
                    'B' => 'mengetahui gambaran umum isi',
                    'C' => 'mengubah isi teks',
                    'D' => 'menulis ulang teks',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Kesimpulan merupakan ...',
                'options' => [
                    'A' => 'kata sulit',
                    'B' => 'kalimat pertama',
                    'C' => 'judul teks',
                    'D' => 'inti akhir pembahasan',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Puisi terdiri atas baris dan ...',
                'options' => [
                    'A' => 'bab',
                    'B' => 'bait',
                    'C' => 'paragraf',
                    'D' => 'dialog',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Persamaan bunyi pada akhir baris puisi disebut ...',
                'options' => [
                    'A' => 'alur',
                    'B' => 'rima',
                    'C' => 'amanat',
                    'D' => 'tema',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Pesan yang ingin disampaikan pengarang disebut ...',
                'options' => [
                    'A' => 'tokoh',
                    'B' => 'tema',
                    'C' => 'amanat',
                    'D' => 'latar',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Gagasan utama dalam cerita disebut ...',
                'options' => [
                    'A' => 'latar',
                    'B' => 'tema',
                    'C' => 'amanat',
                    'D' => 'dialog',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Pelaku dalam cerita disebut ...',
                'options' => [
                    'A' => 'tema',
                    'B' => 'amanat',
                    'C' => 'alur',
                    'D' => 'tokoh',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Tempat dan waktu terjadinya cerita disebut ...',
                'options' => [
                    'A' => 'latar',
                    'B' => 'amanat',
                    'C' => 'tokoh',
                    'D' => 'tema',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Urutan kejadian dalam cerita disebut ...',
                'options' => [
                    'A' => 'tema',
                    'B' => 'latar',
                    'C' => 'alur',
                    'D' => 'amanat',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Tokoh yang biasanya menjadi pihak utama yang baik disebut ...',
                'options' => [
                    'A' => 'protagonis',
                    'B' => 'figuran',
                    'C' => 'narator',
                    'D' => 'antagonis',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Tokoh yang menjadi lawan tokoh utama disebut ...',
                'options' => [
                    'A' => 'figuran',
                    'B' => 'narator',
                    'C' => 'protagonis',
                    'D' => 'antagonis',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Cerita pendek disingkat menjadi ...',
                'options' => [
                    'A' => 'cerpen',
                    'B' => 'cerita',
                    'C' => 'cerpang',
                    'D' => 'cepen',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Cerita berdasarkan khayalan disebut ...',
                'options' => [
                    'A' => 'fiksi',
                    'B' => 'fakta',
                    'C' => 'berita',
                    'D' => 'ilmiah',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Cerita berdasarkan kejadian nyata disebut ...',
                'options' => [
                    'A' => 'dongeng',
                    'B' => 'fiksi',
                    'C' => 'nonfiksi',
                    'D' => 'fantasi',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Pantun biasanya terdiri atas ... baris.',
                'options' => [
                    'A' => 'dua',
                    'B' => 'tiga',
                    'C' => 'empat',
                    'D' => 'lima',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Baris pertama dan kedua pantun disebut ...',
                'options' => [
                    'A' => 'amanat',
                    'B' => 'tema',
                    'C' => 'isi',
                    'D' => 'sampiran',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Baris ketiga dan keempat pantun disebut ...',
                'options' => [
                    'A' => 'isi',
                    'B' => 'sampiran',
                    'C' => 'judul',
                    'D' => 'pembuka',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Pola rima pantun yang umum adalah ...',
                'options' => [
                    'A' => 'A-A-A-A',
                    'B' => 'B-B-A-A',
                    'C' => 'A-B-B-A',
                    'D' => 'A-B-A-B',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Percakapan antartokoh dalam drama disebut ...',
                'options' => [
                    'A' => 'monolog',
                    'B' => 'dialog',
                    'C' => 'deskripsi',
                    'D' => 'narasi',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Berbicara seorang diri dalam drama disebut ...',
                'options' => [
                    'A' => 'monolog',
                    'B' => 'dialog',
                    'C' => 'wawancara',
                    'D' => 'diskusi',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Majas yang memberikan sifat manusia kepada benda disebut ...',
                'options' => [
                    'A' => 'ironi',
                    'B' => 'metafora',
                    'C' => 'personifikasi',
                    'D' => 'hiperbola',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Majas yang membandingkan dua hal secara langsung disebut ...',
                'options' => [
                    'A' => 'hiperbola',
                    'B' => 'litotes',
                    'C' => 'ironi',
                    'D' => 'metafora',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Kalimat \'Apakah kamu sudah makan?\' termasuk kalimat ...',
                'options' => [
                    'A' => 'perintah',
                    'B' => 'seru',
                    'C' => 'berita',
                    'D' => 'tanya',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Kalimat \'Tolong tutup pintu itu!\' termasuk kalimat ...',
                'options' => [
                    'A' => 'perintah',
                    'B' => 'tanya',
                    'C' => 'berita',
                    'D' => 'seru',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Kalimat \'Wah, indah sekali pemandangan ini!\' termasuk kalimat ...',
                'options' => [
                    'A' => 'berita',
                    'B' => 'perintah',
                    'C' => 'tanya',
                    'D' => 'seru',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Kalimat \'Hari ini cuaca cerah.\' termasuk kalimat ...',
                'options' => [
                    'A' => 'perintah',
                    'B' => 'berita',
                    'C' => 'seru',
                    'D' => 'tanya',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Kata \'dan\' menyatakan hubungan ...',
                'options' => [
                    'A' => 'akibat',
                    'B' => 'penambahan',
                    'C' => 'pilihan',
                    'D' => 'sebab',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Kata \'atau\' menyatakan hubungan ...',
                'options' => [
                    'A' => 'pertentangan',
                    'B' => 'pilihan',
                    'C' => 'sebab',
                    'D' => 'akibat',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Kata \'tetapi\' menunjukkan hubungan ...',
                'options' => [
                    'A' => 'pertentangan',
                    'B' => 'penambahan',
                    'C' => 'sebab',
                    'D' => 'tujuan',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Kata \'karena\' menunjukkan hubungan ...',
                'options' => [
                    'A' => 'pilihan',
                    'B' => 'pertentangan',
                    'C' => 'akibat',
                    'D' => 'sebab',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Kata \'sehingga\' menunjukkan hubungan ...',
                'options' => [
                    'A' => 'pertentangan',
                    'B' => 'sebab',
                    'C' => 'akibat',
                    'D' => 'pilihan',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Kata \'agar\' menunjukkan hubungan ...',
                'options' => [
                    'A' => 'sebab',
                    'B' => 'akibat',
                    'C' => 'pertentangan',
                    'D' => 'tujuan',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Kata \'namun\' memiliki makna ...',
                'options' => [
                    'A' => 'pertentangan',
                    'B' => 'penambahan',
                    'C' => 'tujuan',
                    'D' => 'sebab',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Kata \'selain itu\' digunakan untuk menyatakan ...',
                'options' => [
                    'A' => 'sebab',
                    'B' => 'akibat',
                    'C' => 'pertentangan',
                    'D' => 'penambahan',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Orang yang memberikan informasi dalam wawancara disebut ...',
                'options' => [
                    'A' => 'narasumber',
                    'B' => 'pembaca',
                    'C' => 'pendengar',
                    'D' => 'pewawancara',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Orang yang mengajukan pertanyaan dalam wawancara disebut ...',
                'options' => [
                    'A' => 'penonton',
                    'B' => 'pewawancara',
                    'C' => 'pendengar',
                    'D' => 'narasumber',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Bahasa wawancara sebaiknya ...',
                'options' => [
                    'A' => 'membingungkan',
                    'B' => 'tidak jelas',
                    'C' => 'sopan',
                    'D' => 'kasar',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Surat untuk keperluan resmi disebut ...',
                'options' => [
                    'A' => 'surat pribadi',
                    'B' => 'surat resmi',
                    'C' => 'surat cinta',
                    'D' => 'surat keluarga',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Surat kepada teman termasuk ...',
                'options' => [
                    'A' => 'surat dinas',
                    'B' => 'surat pribadi',
                    'C' => 'surat keputusan',
                    'D' => 'surat resmi',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Bahasa surat resmi harus menggunakan bahasa ...',
                'options' => [
                    'A' => 'gaul',
                    'B' => 'santai',
                    'C' => 'baku',
                    'D' => 'bebas',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Orang yang menulis surat disebut ...',
                'options' => [
                    'A' => 'penonton',
                    'B' => 'penerima',
                    'C' => 'pembaca',
                    'D' => 'pengirim',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Orang yang menerima surat disebut ...',
                'options' => [
                    'A' => 'penulis',
                    'B' => 'pengirim',
                    'C' => 'pembuat',
                    'D' => 'penerima',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Daftar judul bab dan nomor halaman disebut ...',
                'options' => [
                    'A' => 'glosarium',
                    'B' => 'daftar isi',
                    'C' => 'daftar pustaka',
                    'D' => 'indeks',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Daftar sumber yang digunakan dalam penulisan disebut ...',
                'options' => [
                    'A' => 'indeks',
                    'B' => 'daftar isi',
                    'C' => 'daftar pustaka',
                    'D' => 'lampiran',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Membaca dengan suara keras disebut membaca ...',
                'options' => [
                    'A' => 'dalam hati',
                    'B' => 'cepat',
                    'C' => 'sekilas',
                    'D' => 'nyaring',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Mendengarkan dengan sungguh-sungguh disebut ...',
                'options' => [
                    'A' => 'menyimak',
                    'B' => 'berbicara',
                    'C' => 'menulis',
                    'D' => 'membaca',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Novel termasuk karya ...',
                'options' => [
                    'A' => 'berita',
                    'B' => 'fiksi',
                    'C' => 'laporan',
                    'D' => 'ilmiah',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Buku yang berisi fakta dan pengetahuan termasuk ...',
                'options' => [
                    'A' => 'fiksi',
                    'B' => 'dongeng',
                    'C' => 'cerpen',
                    'D' => 'nonfiksi',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Dongeng biasanya mengandung ...',
                'options' => [
                    'A' => 'pesan moral',
                    'B' => 'berita aktual',
                    'C' => 'data statistik',
                    'D' => 'rumus matematika',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Kegiatan menyampaikan informasi di depan banyak orang disebut ...',
                'options' => [
                    'A' => 'menyimak',
                    'B' => 'menulis',
                    'C' => 'presentasi',
                    'D' => 'membaca',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Orang yang mendengarkan pembicaraan disebut ...',
                'options' => [
                    'A' => 'penulis',
                    'B' => 'pendengar',
                    'C' => 'narator',
                    'D' => 'pembicara',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Orang yang menyampaikan pidato disebut ...',
                'options' => [
                    'A' => 'penonton',
                    'B' => 'pembicara',
                    'C' => 'pendengar',
                    'D' => 'pembaca',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Bagian awal pidato biasanya berisi ...',
                'options' => [
                    'A' => 'daftar pustaka',
                    'B' => 'salam pembuka',
                    'C' => 'lampiran',
                    'D' => 'kesimpulan',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Bagian akhir pidato biasanya berisi ...',
                'options' => [
                    'A' => 'identitas tokoh',
                    'B' => 'judul',
                    'C' => 'daftar isi',
                    'D' => 'salam penutup',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Tujuan pidato adalah ...',
                'options' => [
                    'A' => 'menyampaikan gagasan kepada pendengar',
                    'B' => 'membuat tabel',
                    'C' => 'membuat pantun',
                    'D' => 'menulis cerita',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Tujuan teks prosedur adalah ...',
                'options' => [
                    'A' => 'menceritakan pengalaman',
                    'B' => 'menghibur pembaca',
                    'C' => 'menjelaskan langkah melakukan sesuatu',
                    'D' => 'menggambarkan tokoh',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Kata \'pertama, kemudian, selanjutnya\' banyak digunakan dalam teks ...',
                'options' => [
                    'A' => 'deskripsi',
                    'B' => 'prosedur',
                    'C' => 'iklan',
                    'D' => 'puisi',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Teks laporan biasanya berisi ...',
                'options' => [
                    'A' => 'pantun',
                    'B' => 'informasi berdasarkan pengamatan',
                    'C' => 'cerita khayalan',
                    'D' => 'dialog tokoh',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Tujuan membuat laporan adalah ...',
                'options' => [
                    'A' => 'membuat cerita khayalan',
                    'B' => 'menyampaikan hasil kegiatan atau pengamatan',
                    'C' => 'membuat puisi',
                    'D' => 'menghibur pembaca',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Bahasa dalam laporan sebaiknya ...',
                'options' => [
                    'A' => 'tidak teratur',
                    'B' => 'baku dan jelas',
                    'C' => 'berlebihan',
                    'D' => 'gaul',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Tujuan utama iklan adalah ...',
                'options' => [
                    'A' => 'menceritakan pengalaman',
                    'B' => 'menawarkan atau mempromosikan sesuatu',
                    'C' => 'menghibur',
                    'D' => 'menulis puisi',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Bahasa iklan sebaiknya ...',
                'options' => [
                    'A' => 'sulit dipahami',
                    'B' => 'panjang dan membingungkan',
                    'C' => 'tidak menarik',
                    'D' => 'menarik dan mudah dipahami',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Slogan biasanya berupa ...',
                'options' => [
                    'A' => 'kalimat singkat dan menarik',
                    'B' => 'cerita panjang',
                    'C' => 'novel',
                    'D' => 'paragraf panjang',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Contoh slogan tentang kebersihan adalah ...',
                'options' => [
                    'A' => 'Pergi ke sekolah',
                    'B' => 'Bersih itu sehat',
                    'C' => 'Bermain bersama teman',
                    'D' => 'Belajar setiap hari',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Kata \'berlari\' termasuk kata ...',
                'options' => [
                    'A' => 'benda',
                    'B' => 'sifat',
                    'C' => 'bilangan',
                    'D' => 'kerja',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Kata \'merah\' termasuk kata ...',
                'options' => [
                    'A' => 'kerja',
                    'B' => 'benda',
                    'C' => 'bilangan',
                    'D' => 'sifat',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Kata \'sekolah\' termasuk kata ...',
                'options' => [
                    'A' => 'kerja',
                    'B' => 'sifat',
                    'C' => 'keterangan',
                    'D' => 'benda',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Kata \'sangat\' termasuk kata ...',
                'options' => [
                    'A' => 'ganti',
                    'B' => 'keterangan',
                    'C' => 'benda',
                    'D' => 'kerja',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Kata yang menggantikan nama orang disebut kata ...',
                'options' => [
                    'A' => 'sifat',
                    'B' => 'kerja',
                    'C' => 'ganti',
                    'D' => 'bilangan',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Kata ganti orang pertama adalah ...',
                'options' => [
                    'A' => 'dia',
                    'B' => 'saya',
                    'C' => 'kamu',
                    'D' => 'mereka',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Kata ganti orang kedua adalah ...',
                'options' => [
                    'A' => 'kamu',
                    'B' => 'kami',
                    'C' => 'saya',
                    'D' => 'mereka',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Kata ganti orang ketiga adalah ...',
                'options' => [
                    'A' => 'kamu',
                    'B' => 'kita',
                    'C' => 'dia',
                    'D' => 'aku',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Kata yang menunjukkan jumlah disebut kata ...',
                'options' => [
                    'A' => 'kerja',
                    'B' => 'bilangan',
                    'C' => 'tanya',
                    'D' => 'sifat',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Contoh kata bilangan adalah ...',
                'options' => [
                    'A' => 'lima',
                    'B' => 'berlari',
                    'C' => 'indah',
                    'D' => 'rumah',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Dalam \'Budi menendang bola\', subjeknya adalah ...',
                'options' => [
                    'A' => 'Budi',
                    'B' => 'menendang bola',
                    'C' => 'bola',
                    'D' => 'menendang',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Dalam \'Budi menendang bola\', predikatnya adalah ...',
                'options' => [
                    'A' => 'Budi',
                    'B' => 'Budi menendang',
                    'C' => 'bola',
                    'D' => 'menendang',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Dalam \'Budi menendang bola\', objeknya adalah ...',
                'options' => [
                    'A' => 'menendang',
                    'B' => 'bola',
                    'C' => 'menendang bola',
                    'D' => 'Budi',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Kata \'pelari\' berasal dari kata dasar ...',
                'options' => [
                    'A' => 'berlari',
                    'B' => 'lari',
                    'C' => 'pelarian',
                    'D' => 'larikan',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Kata \'makanan\' berasal dari kata dasar ...',
                'options' => [
                    'A' => 'pemakan',
                    'B' => 'makan',
                    'C' => 'makanan',
                    'D' => 'memakan',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Imbuhan pada kata \'terjatuh\' adalah ...',
                'options' => [
                    'A' => 'pe-',
                    'B' => 'ber-',
                    'C' => 'me-',
                    'D' => 'ter-',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Kata \'anak-anak\' merupakan contoh ...',
                'options' => [
                    'A' => 'kata serapan',
                    'B' => 'kata majemuk',
                    'C' => 'kata ulang',
                    'D' => 'kata depan',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Ungkapan \'buah tangan\' berarti ...',
                'options' => [
                    'A' => 'tangan yang sakit',
                    'B' => 'buah di tangan',
                    'C' => 'oleh-oleh',
                    'D' => 'buah yang dibawa',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Ungkapan \'besar kepala\' berarti ...',
                'options' => [
                    'A' => 'sakit kepala',
                    'B' => 'sombong',
                    'C' => 'tinggi',
                    'D' => 'pintar',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Ungkapan \'kambing hitam\' berarti ...',
                'options' => [
                    'A' => 'orang pemberani',
                    'B' => 'orang kaya',
                    'C' => 'orang yang disalahkan',
                    'D' => 'hewan hitam',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Kalimat langsung yang tepat adalah ...',
                'options' => [
                    'A' => 'Ibu mengatakan saya belajar.',
                    'B' => 'Ibu menyuruh saya belajar.',
                    'C' => 'Ibu berkata bahwa saya harus belajar.',
                    'D' => 'Ibu berkata, "Kamu harus belajar."',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Kalimat yang menunjukkan larangan adalah ...',
                'options' => [
                    'A' => 'Silakan masuk.',
                    'B' => 'Tolong duduk.',
                    'C' => 'Mari belajar.',
                    'D' => 'Jangan berlari di dalam kelas.',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Kalimat ajakan ditandai dengan kata ...',
                'options' => [
                    'A' => 'jangan',
                    'B' => 'bukan',
                    'C' => 'mari',
                    'D' => 'tidak',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Contoh kalimat ajakan adalah ...',
                'options' => [
                    'A' => 'Jangan membuang sampah.',
                    'B' => 'Apakah kamu belajar?',
                    'C' => 'Saya sedang membaca.',
                    'D' => 'Mari menjaga kebersihan.',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Kata \'di\' sebagai kata depan ditulis ...',
                'options' => [
                    'A' => 'dengan huruf kapital semua',
                    'B' => 'terpisah dari tempat',
                    'C' => 'serangkai dengan tempat',
                    'D' => 'menggunakan tanda hubung',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Penulisan imbuhan \'di-\' yang tepat adalah ...',
                'options' => [
                    'A' => 'dibaca',
                    'B' => 'di baca',
                    'C' => 'di-baca',
                    'D' => 'diBaca',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Kata \'ditulis\' menggunakan \'di-\' sebagai ...',
                'options' => [
                    'A' => 'kata sifat',
                    'B' => 'kata benda',
                    'C' => 'imbuhan',
                    'D' => 'kata depan',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Kata \'di sekolah\' menggunakan \'di\' sebagai ...',
                'options' => [
                    'A' => 'kata sifat',
                    'B' => 'imbuhan',
                    'C' => 'kata depan',
                    'D' => 'kata kerja',
                ],
                'correct' => 'C',
            ],
        ];

        $ipa = [
            [
                'question' => 'Organ utama untuk bernapas pada manusia adalah ...',
                'options' => [
                    'A' => 'ginjal',
                    'B' => 'jantung',
                    'C' => 'paru-paru',
                    'D' => 'lambung',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Organ yang memompa darah ke seluruh tubuh adalah ...',
                'options' => [
                    'A' => 'hati',
                    'B' => 'jantung',
                    'C' => 'lambung',
                    'D' => 'paru-paru',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Tempat pertukaran oksigen dan karbon dioksida di paru-paru adalah ...',
                'options' => [
                    'A' => 'alveolus',
                    'B' => 'bronkus',
                    'C' => 'trakea',
                    'D' => 'laring',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Gas yang dibutuhkan manusia untuk bernapas adalah ...',
                'options' => [
                    'A' => 'nitrogen',
                    'B' => 'karbon dioksida',
                    'C' => 'oksigen',
                    'D' => 'hidrogen',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Gas hasil pernapasan yang dikeluarkan tubuh adalah ...',
                'options' => [
                    'A' => 'nitrogen',
                    'B' => 'karbon dioksida',
                    'C' => 'oksigen',
                    'D' => 'helium',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Proses tumbuhan membuat makanan sendiri disebut ...',
                'options' => [
                    'A' => 'respirasi',
                    'B' => 'fotosintesis',
                    'C' => 'transpirasi',
                    'D' => 'evaporasi',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Zat hijau daun yang membantu fotosintesis disebut ...',
                'options' => [
                    'A' => 'keratin',
                    'B' => 'klorofil',
                    'C' => 'melanin',
                    'D' => 'hemoglobin',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Bahan utama fotosintesis yang berasal dari udara adalah ...',
                'options' => [
                    'A' => 'nitrogen',
                    'B' => 'karbon dioksida',
                    'C' => 'oksigen',
                    'D' => 'helium',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Bahan yang diserap akar untuk fotosintesis adalah ...',
                'options' => [
                    'A' => 'minyak',
                    'B' => 'air',
                    'C' => 'oksigen',
                    'D' => 'garam',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Energi utama untuk fotosintesis berasal dari ...',
                'options' => [
                    'A' => 'cahaya matahari',
                    'B' => 'suara',
                    'C' => 'tanah',
                    'D' => 'angin',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Bagian tumbuhan yang menyerap air dan mineral adalah ...',
                'options' => [
                    'A' => 'buah',
                    'B' => 'daun',
                    'C' => 'akar',
                    'D' => 'bunga',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Bagian tumbuhan tempat utama fotosintesis adalah ...',
                'options' => [
                    'A' => 'batang',
                    'B' => 'daun',
                    'C' => 'bunga',
                    'D' => 'akar',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Fungsi batang adalah ...',
                'options' => [
                    'A' => 'menyerap cahaya saja',
                    'B' => 'menghasilkan darah',
                    'C' => 'mencerna makanan',
                    'D' => 'menopang tumbuhan dan mengangkut zat',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Alat perkembangbiakan generatif pada tumbuhan berbunga adalah ...',
                'options' => [
                    'A' => 'bunga',
                    'B' => 'akar',
                    'C' => 'batang',
                    'D' => 'daun',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Hewan yang memakan tumbuhan disebut ...',
                'options' => [
                    'A' => 'karnivor',
                    'B' => 'herbivor',
                    'C' => 'omnivor',
                    'D' => 'insektivor',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Hewan yang memakan daging disebut ...',
                'options' => [
                    'A' => 'herbivor',
                    'B' => 'karnivor',
                    'C' => 'omnivor',
                    'D' => 'frugivor',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Hewan yang memakan tumbuhan dan hewan disebut ...',
                'options' => [
                    'A' => 'herbivor',
                    'B' => 'insektivor',
                    'C' => 'karnivor',
                    'D' => 'omnivor',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Contoh hewan herbivor adalah ...',
                'options' => [
                    'A' => 'sapi',
                    'B' => 'harimau',
                    'C' => 'elang',
                    'D' => 'buaya',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Contoh hewan karnivor adalah ...',
                'options' => [
                    'A' => 'harimau',
                    'B' => 'sapi',
                    'C' => 'kelinci',
                    'D' => 'kambing',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Contoh hewan omnivor adalah ...',
                'options' => [
                    'A' => 'ayam',
                    'B' => 'sapi',
                    'C' => 'harimau',
                    'D' => 'kambing',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Rangka berfungsi terutama untuk ...',
                'options' => [
                    'A' => 'menghasilkan suara',
                    'B' => 'memompa darah',
                    'C' => 'menopang tubuh',
                    'D' => 'mencerna makanan',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Tulang yang melindungi otak adalah ...',
                'options' => [
                    'A' => 'tulang paha',
                    'B' => 'tulang belakang',
                    'C' => 'tulang tengkorak',
                    'D' => 'tulang rusuk',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Tulang yang melindungi jantung dan paru-paru adalah ...',
                'options' => [
                    'A' => 'tulang lengan',
                    'B' => 'tulang paha',
                    'C' => 'tulang tengkorak',
                    'D' => 'tulang rusuk',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Sendi yang memungkinkan gerak satu arah seperti siku disebut ...',
                'options' => [
                    'A' => 'sendi peluru',
                    'B' => 'sendi engsel',
                    'C' => 'sendi pelana',
                    'D' => 'sendi putar',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Sendi pada bahu yang memungkinkan banyak arah disebut ...',
                'options' => [
                    'A' => 'sendi kaku',
                    'B' => 'sendi putar',
                    'C' => 'sendi peluru',
                    'D' => 'sendi engsel',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Darah yang kaya oksigen umumnya berwarna ...',
                'options' => [
                    'A' => 'hijau',
                    'B' => 'kuning',
                    'C' => 'merah cerah',
                    'D' => 'biru',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Sel darah merah berfungsi mengangkut ...',
                'options' => [
                    'A' => 'lemak',
                    'B' => 'sisa makanan',
                    'C' => 'oksigen',
                    'D' => 'hormon saja',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Sel darah putih berfungsi ...',
                'options' => [
                    'A' => 'melawan kuman',
                    'B' => 'menghasilkan empedu',
                    'C' => 'mengangkut oksigen',
                    'D' => 'membekukan darah',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Keping darah berperan dalam ...',
                'options' => [
                    'A' => 'pencernaan',
                    'B' => 'penglihatan',
                    'C' => 'pernapasan',
                    'D' => 'pembekuan darah',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Organ pencernaan tempat makanan pertama kali masuk adalah ...',
                'options' => [
                    'A' => 'usus halus',
                    'B' => 'kerongkongan',
                    'C' => 'mulut',
                    'D' => 'lambung',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Enzim amilase dalam air liur membantu mencerna ...',
                'options' => [
                    'A' => 'protein',
                    'B' => 'karbohidrat',
                    'C' => 'lemak',
                    'D' => 'vitamin',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Lambung berfungsi utama untuk ...',
                'options' => [
                    'A' => 'menghasilkan urin',
                    'B' => 'memompa darah',
                    'C' => 'mencerna makanan',
                    'D' => 'menyaring udara',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Penyerapan sari-sari makanan terutama terjadi di ...',
                'options' => [
                    'A' => 'lambung',
                    'B' => 'usus besar',
                    'C' => 'kerongkongan',
                    'D' => 'usus halus',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Penyerapan air terutama terjadi di ...',
                'options' => [
                    'A' => 'mulut',
                    'B' => 'lambung',
                    'C' => 'usus halus',
                    'D' => 'usus besar',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Organ yang menyaring darah dan membentuk urine adalah ...',
                'options' => [
                    'A' => 'jantung',
                    'B' => 'ginjal',
                    'C' => 'lambung',
                    'D' => 'paru-paru',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Urine disimpan sementara di ...',
                'options' => [
                    'A' => 'hati',
                    'B' => 'ginjal',
                    'C' => 'kandung kemih',
                    'D' => 'usus',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Kulit membantu tubuh mengeluarkan ...',
                'options' => [
                    'A' => 'ludah',
                    'B' => 'urin',
                    'C' => 'keringat',
                    'D' => 'empedu',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Perubahan air menjadi uap disebut ...',
                'options' => [
                    'A' => 'membeku',
                    'B' => 'mengembun',
                    'C' => 'mencair',
                    'D' => 'menguap',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Perubahan uap air menjadi cair disebut ...',
                'options' => [
                    'A' => 'menyublim',
                    'B' => 'menguap',
                    'C' => 'membeku',
                    'D' => 'mengembun',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Perubahan cair menjadi padat disebut ...',
                'options' => [
                    'A' => 'mengembun',
                    'B' => 'mencair',
                    'C' => 'membeku',
                    'D' => 'menguap',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Perubahan padat menjadi cair disebut ...',
                'options' => [
                    'A' => 'mengembun',
                    'B' => 'mencair',
                    'C' => 'membeku',
                    'D' => 'menguap',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Es yang berubah langsung menjadi uap mengalami ...',
                'options' => [
                    'A' => 'menyublim',
                    'B' => 'membeku',
                    'C' => 'mengembun',
                    'D' => 'mencair',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Benda yang dapat ditarik magnet disebut benda ...',
                'options' => [
                    'A' => 'isolator',
                    'B' => 'transparan',
                    'C' => 'magnetis',
                    'D' => 'elastis',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Contoh benda yang dapat ditarik magnet adalah ...',
                'options' => [
                    'A' => 'kertas',
                    'B' => 'besi',
                    'C' => 'plastik',
                    'D' => 'kayu',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Gaya dapat menyebabkan benda ...',
                'options' => [
                    'A' => 'berubah warna saja',
                    'B' => 'selalu diam',
                    'C' => 'bergerak atau berubah bentuk',
                    'D' => 'menghilang',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Gaya gravitasi bumi menyebabkan benda ...',
                'options' => [
                    'A' => 'bergerak ke atas',
                    'B' => 'jatuh ke bawah',
                    'C' => 'melayang selamanya',
                    'D' => 'menghilang',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Gaya gesek terjadi ketika ...',
                'options' => [
                    'A' => 'dua permukaan bersentuhan',
                    'B' => 'benda tidak bersentuhan',
                    'C' => 'cahaya dipantulkan',
                    'D' => 'air menguap',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Sumber energi utama bagi bumi adalah ...',
                'options' => [
                    'A' => 'matahari',
                    'B' => 'angin malam',
                    'C' => 'batu',
                    'D' => 'bulan',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Energi yang tersimpan dalam makanan adalah energi ...',
                'options' => [
                    'A' => 'bunyi',
                    'B' => 'gerak',
                    'C' => 'cahaya',
                    'D' => 'kimia',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Energi pada lampu yang menyala terutama berupa ...',
                'options' => [
                    'A' => 'cahaya',
                    'B' => 'gravitasi',
                    'C' => 'magnet',
                    'D' => 'kimia saja',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Energi pada kipas angin yang berputar berupa ...',
                'options' => [
                    'A' => 'gerak',
                    'B' => 'cahaya',
                    'C' => 'bunyi saja',
                    'D' => 'kimia',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Bunyi dapat merambat melalui ...',
                'options' => [
                    'A' => 'bayangan',
                    'B' => 'zat perantara',
                    'C' => 'ruang hampa saja',
                    'D' => 'cahaya saja',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Benda yang menghasilkan bunyi disebut ...',
                'options' => [
                    'A' => 'sumber cahaya',
                    'B' => 'konduktor',
                    'C' => 'isolator',
                    'D' => 'sumber bunyi',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Cahaya merambat secara ...',
                'options' => [
                    'A' => 'lurus',
                    'B' => 'melingkar',
                    'C' => 'berkelok-kelok selalu',
                    'D' => 'zig-zag',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Benda yang dapat ditembus cahaya disebut ...',
                'options' => [
                    'A' => 'transparan',
                    'B' => 'opak',
                    'C' => 'konduktor',
                    'D' => 'magnetis',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Cermin datar menghasilkan bayangan yang ...',
                'options' => [
                    'A' => 'tegak dan sama besar',
                    'B' => 'terbalik dan lebih besar',
                    'C' => 'tegak dan selalu lebih kecil',
                    'D' => 'tidak terbentuk',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Pelangi terjadi karena cahaya mengalami ...',
                'options' => [
                    'A' => 'pembiasan dan penguraian',
                    'B' => 'pembekuan',
                    'C' => 'pembakaran',
                    'D' => 'penguapan',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Planet tempat manusia hidup adalah ...',
                'options' => [
                    'A' => 'Bumi',
                    'B' => 'Mars',
                    'C' => 'Jupiter',
                    'D' => 'Venus',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Satelit alami Bumi adalah ...',
                'options' => [
                    'A' => 'Mars',
                    'B' => 'Matahari',
                    'C' => 'Venus',
                    'D' => 'Bulan',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Pusat tata surya adalah ...',
                'options' => [
                    'A' => 'Bulan',
                    'B' => 'Jupiter',
                    'C' => 'Bumi',
                    'D' => 'Matahari',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Planet yang paling dekat dengan Matahari adalah ...',
                'options' => [
                    'A' => 'Mars',
                    'B' => 'Venus',
                    'C' => 'Merkurius',
                    'D' => 'Bumi',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Planet terbesar dalam tata surya adalah ...',
                'options' => [
                    'A' => 'Jupiter',
                    'B' => 'Neptunus',
                    'C' => 'Saturnus',
                    'D' => 'Bumi',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Planet yang dikenal memiliki cincin paling jelas adalah ...',
                'options' => [
                    'A' => 'Merkurius',
                    'B' => 'Venus',
                    'C' => 'Mars',
                    'D' => 'Saturnus',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Rotasi Bumi menyebabkan ...',
                'options' => [
                    'A' => 'siang dan malam',
                    'B' => 'pasang surut saja',
                    'C' => 'gerhana setiap hari',
                    'D' => 'pergantian musim saja',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Revolusi Bumi adalah gerak Bumi mengelilingi ...',
                'options' => [
                    'A' => 'Mars',
                    'B' => 'Bulan',
                    'C' => 'Matahari',
                    'D' => 'porosnya',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Revolusi Bumi berlangsung sekitar ...',
                'options' => [
                    'A' => '30 hari',
                    'B' => '365 hari',
                    'C' => '7 hari',
                    'D' => '24 jam',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Rotasi Bumi berlangsung sekitar ...',
                'options' => [
                    'A' => '7 hari',
                    'B' => '24 jam',
                    'C' => '365 hari',
                    'D' => '12 jam',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Gerhana Matahari terjadi ketika ...',
                'options' => [
                    'A' => 'Matahari di antara Bumi dan Bulan',
                    'B' => 'Mars di antara Bumi dan Bulan',
                    'C' => 'Bulan berada di antara Matahari dan Bumi',
                    'D' => 'Bumi di antara Matahari dan Bulan',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Gerhana Bulan terjadi ketika ...',
                'options' => [
                    'A' => 'Matahari di antara Bumi dan Bulan',
                    'B' => 'Bumi berada di antara Matahari dan Bulan',
                    'C' => 'Bulan di antara Matahari dan Bumi',
                    'D' => 'Venus di antara Bumi dan Bulan',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Lapisan udara yang menyelimuti Bumi disebut ...',
                'options' => [
                    'A' => 'litosfer',
                    'B' => 'hidrosfer',
                    'C' => 'atmosfer',
                    'D' => 'biosfer',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Air di permukaan bumi termasuk bagian dari ...',
                'options' => [
                    'A' => 'hidrosfer',
                    'B' => 'litosfer',
                    'C' => 'stratosfer',
                    'D' => 'atmosfer',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Lapisan batuan terluar Bumi disebut ...',
                'options' => [
                    'A' => 'litosfer',
                    'B' => 'hidrosfer',
                    'C' => 'biosfer',
                    'D' => 'atmosfer',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Proses air menguap karena panas Matahari disebut bagian dari ...',
                'options' => [
                    'A' => 'siklus batuan',
                    'B' => 'siklus hidup',
                    'C' => 'siklus air',
                    'D' => 'siklus karbon saja',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Hujan termasuk proses air kembali ke permukaan melalui ...',
                'options' => [
                    'A' => 'presipitasi',
                    'B' => 'infiltrasi',
                    'C' => 'kondensasi',
                    'D' => 'evaporasi',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Air hujan yang meresap ke tanah disebut ...',
                'options' => [
                    'A' => 'evaporasi',
                    'B' => 'presipitasi',
                    'C' => 'transpirasi',
                    'D' => 'infiltrasi',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Tumbuhan melepaskan uap air melalui daun dalam proses ...',
                'options' => [
                    'A' => 'infiltrasi',
                    'B' => 'transpirasi',
                    'C' => 'kondensasi',
                    'D' => 'presipitasi',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Makhluk hidup yang membuat makanan sendiri disebut ...',
                'options' => [
                    'A' => 'konsumen',
                    'B' => 'predator',
                    'C' => 'produsen',
                    'D' => 'pengurai',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Makhluk hidup yang memakan organisme lain disebut ...',
                'options' => [
                    'A' => 'pengurai',
                    'B' => 'produsen',
                    'C' => 'tumbuhan',
                    'D' => 'konsumen',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Organisme yang menguraikan sisa makhluk hidup disebut ...',
                'options' => [
                    'A' => 'herbivor',
                    'B' => 'produsen',
                    'C' => 'konsumen',
                    'D' => 'pengurai',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Contoh pengurai adalah ...',
                'options' => [
                    'A' => 'sapi',
                    'B' => 'rumput',
                    'C' => 'elang',
                    'D' => 'jamur',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Hubungan makan dan dimakan dalam ekosistem disebut ...',
                'options' => [
                    'A' => 'rantai makanan',
                    'B' => 'siklus air',
                    'C' => 'jaring saraf',
                    'D' => 'daur batu',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Tumbuhan dalam rantai makanan biasanya berperan sebagai ...',
                'options' => [
                    'A' => 'pengurai',
                    'B' => 'konsumen II',
                    'C' => 'konsumen I',
                    'D' => 'produsen',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Energi dalam rantai makanan mengalir dari ...',
                'options' => [
                    'A' => 'pengurai ke Matahari',
                    'B' => 'konsumen ke produsen saja',
                    'C' => 'produsen ke konsumen',
                    'D' => 'konsumen ke Matahari',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Habitat adalah ...',
                'options' => [
                    'A' => 'tempat hidup organisme',
                    'B' => 'jenis makanan',
                    'C' => 'warna tubuh',
                    'D' => 'cara berkembang biak',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Adaptasi adalah ...',
                'options' => [
                    'A' => 'perpindahan planet',
                    'B' => 'perubahan cuaca harian',
                    'C' => 'penyesuaian makhluk hidup terhadap lingkungan',
                    'D' => 'penguraian makanan',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Bunglon mengubah warna tubuh sebagai contoh ...',
                'options' => [
                    'A' => 'reproduksi',
                    'B' => 'adaptasi',
                    'C' => 'fotosintesis',
                    'D' => 'respirasi',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Kaktus memiliki daun berbentuk duri untuk ...',
                'options' => [
                    'A' => 'mengurangi penguapan',
                    'B' => 'menarik magnet',
                    'C' => 'mempercepat penguapan',
                    'D' => 'menyerap suara',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Bebek memiliki kaki berselaput untuk ...',
                'options' => [
                    'A' => 'memanjat',
                    'B' => 'terbang tinggi',
                    'C' => 'berenang',
                    'D' => 'menggali tanah',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Ikan bernapas menggunakan ...',
                'options' => [
                    'A' => 'trakea',
                    'B' => 'paru-paru',
                    'C' => 'insang',
                    'D' => 'kulit saja',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Serangga bernapas menggunakan ...',
                'options' => [
                    'A' => 'insang',
                    'B' => 'ginjal',
                    'C' => 'trakea',
                    'D' => 'paru-paru manusia',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Katak dewasa bernapas menggunakan ...',
                'options' => [
                    'A' => 'akar',
                    'B' => 'trakea saja',
                    'C' => 'insang saja',
                    'D' => 'paru-paru dan kulit',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Metamorfosis sempurna memiliki tahap ...',
                'options' => [
                    'A' => 'telur-dewasa',
                    'B' => 'telur-nimfa-dewasa',
                    'C' => 'telur-larva-pupa-dewasa',
                    'D' => 'larva-dewasa saja',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Contoh hewan yang mengalami metamorfosis sempurna adalah ...',
                'options' => [
                    'A' => 'kupu-kupu',
                    'B' => 'ayam',
                    'C' => 'kucing',
                    'D' => 'belalang',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Metamorfosis tidak sempurna tidak memiliki tahap ...',
                'options' => [
                    'A' => 'dewasa',
                    'B' => 'nimfa',
                    'C' => 'telur',
                    'D' => 'pupa',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Contoh hewan metamorfosis tidak sempurna adalah ...',
                'options' => [
                    'A' => 'kupu-kupu',
                    'B' => 'belalang',
                    'C' => 'nyamuk',
                    'D' => 'lalat',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Perkembangbiakan tumbuhan dengan biji disebut ...',
                'options' => [
                    'A' => 'vegetatif',
                    'B' => 'tunas',
                    'C' => 'fragmentasi',
                    'D' => 'generatif',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Contoh perkembangbiakan vegetatif alami adalah ...',
                'options' => [
                    'A' => 'pembuahan',
                    'B' => 'penyerbukan',
                    'C' => 'umbi',
                    'D' => 'biji',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Kentang berkembang biak secara vegetatif dengan ...',
                'options' => [
                    'A' => 'umbi batang',
                    'B' => 'spora',
                    'C' => 'umbi lapis',
                    'D' => 'rimpang',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Bawang merah berkembang biak dengan ...',
                'options' => [
                    'A' => 'umbi batang',
                    'B' => 'biji saja',
                    'C' => 'rimpang',
                    'D' => 'umbi lapis',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Jahe berkembang biak dengan ...',
                'options' => [
                    'A' => 'umbi lapis',
                    'B' => 'umbi batang',
                    'C' => 'spora',
                    'D' => 'rimpang',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Lumut dan paku dapat berkembang biak dengan ...',
                'options' => [
                    'A' => 'tunas saja',
                    'B' => 'spora',
                    'C' => 'umbi',
                    'D' => 'biji saja',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Penyerbukan adalah peristiwa jatuhnya serbuk sari ke ...',
                'options' => [
                    'A' => 'buah',
                    'B' => 'akar',
                    'C' => 'kepala putik',
                    'D' => 'daun',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Pembuahan pada tumbuhan menghasilkan ...',
                'options' => [
                    'A' => 'serbuk sari',
                    'B' => 'zigot',
                    'C' => 'nektar',
                    'D' => 'kelopak',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Hewan yang bertelur disebut ...',
                'options' => [
                    'A' => 'ovipar',
                    'B' => 'vivipar',
                    'C' => 'ovovivipar',
                    'D' => 'herbivor',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Hewan yang melahirkan disebut ...',
                'options' => [
                    'A' => 'vivipar',
                    'B' => 'karnivor',
                    'C' => 'ovipar',
                    'D' => 'ovovivipar',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Hewan yang telurnya menetas di dalam tubuh induk disebut ...',
                'options' => [
                    'A' => 'ovovivipar',
                    'B' => 'ovipar',
                    'C' => 'herbivor',
                    'D' => 'vivipar',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Contoh hewan vivipar adalah ...',
                'options' => [
                    'A' => 'ayam',
                    'B' => 'kucing',
                    'C' => 'ikan',
                    'D' => 'kupu-kupu',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Contoh hewan ovipar adalah ...',
                'options' => [
                    'A' => 'kambing',
                    'B' => 'sapi',
                    'C' => 'kucing',
                    'D' => 'ayam',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Salah satu ciri makhluk hidup adalah ...',
                'options' => [
                    'A' => 'tidak tumbuh',
                    'B' => 'tidak membutuhkan energi',
                    'C' => 'bernapas',
                    'D' => 'tidak bereproduksi',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Pertumbuhan adalah proses ...',
                'options' => [
                    'A' => 'berkurangnya ukuran',
                    'B' => 'perubahan warna saja',
                    'C' => 'bertambah ukuran tubuh',
                    'D' => 'berpindah tempat',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Perkembangan berkaitan dengan ...',
                'options' => [
                    'A' => 'gerak planet',
                    'B' => 'berat benda mati',
                    'C' => 'perubahan cuaca',
                    'D' => 'kematangan fungsi tubuh',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Vitamin yang banyak membantu kesehatan mata adalah ...',
                'options' => [
                    'A' => 'vitamin C',
                    'B' => 'vitamin K',
                    'C' => 'vitamin B12',
                    'D' => 'vitamin A',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Vitamin yang membantu pembekuan darah adalah ...',
                'options' => [
                    'A' => 'vitamin D',
                    'B' => 'vitamin K',
                    'C' => 'vitamin C',
                    'D' => 'vitamin A',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Mineral yang penting untuk tulang dan gigi adalah ...',
                'options' => [
                    'A' => 'natrium saja',
                    'B' => 'kalsium',
                    'C' => 'klorin',
                    'D' => 'iodium saja',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Zat makanan pembangun tubuh adalah ...',
                'options' => [
                    'A' => 'karbohidrat saja',
                    'B' => 'air saja',
                    'C' => 'protein',
                    'D' => 'mineral saja',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Zat makanan sumber energi utama adalah ...',
                'options' => [
                    'A' => 'vitamin',
                    'B' => 'air',
                    'C' => 'mineral',
                    'D' => 'karbohidrat',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Lemak berfungsi antara lain sebagai ...',
                'options' => [
                    'A' => 'penghasil suara',
                    'B' => 'pembentuk cahaya',
                    'C' => 'pengganti oksigen',
                    'D' => 'cadangan energi',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Air bagi tubuh berfungsi membantu ...',
                'options' => [
                    'A' => 'membekukan darah',
                    'B' => 'menghilangkan oksigen',
                    'C' => 'menghentikan metabolisme',
                    'D' => 'berbagai proses tubuh',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Alat untuk mengukur suhu adalah ...',
                'options' => [
                    'A' => 'higrometer',
                    'B' => 'termometer',
                    'C' => 'anemometer',
                    'D' => 'barometer',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Alat untuk mengukur tekanan udara adalah ...',
                'options' => [
                    'A' => 'neraca',
                    'B' => 'barometer',
                    'C' => 'stopwatch',
                    'D' => 'termometer',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Alat untuk mengukur kecepatan angin adalah ...',
                'options' => [
                    'A' => 'termometer',
                    'B' => 'mikroskop',
                    'C' => 'anemometer',
                    'D' => 'barometer',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Satuan suhu yang umum digunakan di Indonesia adalah ...',
                'options' => [
                    'A' => 'kilogram',
                    'B' => 'meter',
                    'C' => 'liter',
                    'D' => 'derajat Celsius',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Satuan panjang dalam SI adalah ...',
                'options' => [
                    'A' => 'detik',
                    'B' => 'gram',
                    'C' => 'liter',
                    'D' => 'meter',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Satuan massa dalam SI adalah ...',
                'options' => [
                    'A' => 'ampere',
                    'B' => 'liter',
                    'C' => 'kilogram',
                    'D' => 'meter',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Satuan waktu dalam SI adalah ...',
                'options' => [
                    'A' => 'kilogram',
                    'B' => 'liter',
                    'C' => 'sekon',
                    'D' => 'meter',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Benda yang menghantarkan panas dengan baik disebut ...',
                'options' => [
                    'A' => 'magnetis',
                    'B' => 'konduktor',
                    'C' => 'isolator',
                    'D' => 'transparan',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Contoh konduktor panas adalah ...',
                'options' => [
                    'A' => 'kayu',
                    'B' => 'karet',
                    'C' => 'logam',
                    'D' => 'plastik',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Benda yang sulit menghantarkan panas disebut ...',
                'options' => [
                    'A' => 'transparan',
                    'B' => 'konduktor',
                    'C' => 'isolator',
                    'D' => 'magnet',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Contoh isolator panas adalah ...',
                'options' => [
                    'A' => 'besi',
                    'B' => 'tembaga',
                    'C' => 'aluminium',
                    'D' => 'kayu',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Pemuaian terjadi ketika benda umumnya ...',
                'options' => [
                    'A' => 'dilarutkan',
                    'B' => 'didinginkan',
                    'C' => 'dibekukan',
                    'D' => 'dipanaskan',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Termometer bekerja berdasarkan perubahan ...',
                'options' => [
                    'A' => 'arah angin',
                    'B' => 'warna bumi',
                    'C' => 'massa udara',
                    'D' => 'suhu',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Sumber listrik pada senter biasanya berupa ...',
                'options' => [
                    'A' => 'baterai',
                    'B' => 'magnet',
                    'C' => 'termometer',
                    'D' => 'cermin',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Rangkaian listrik yang hanya memiliki satu jalur disebut ...',
                'options' => [
                    'A' => 'seri',
                    'B' => 'terbuka',
                    'C' => 'paralel',
                    'D' => 'campuran',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Rangkaian dengan beberapa cabang disebut ...',
                'options' => [
                    'A' => 'seri',
                    'B' => 'magnet',
                    'C' => 'tertutup satu jalur',
                    'D' => 'paralel',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Bahan yang dapat menghantarkan listrik dengan baik disebut ...',
                'options' => [
                    'A' => 'transparan',
                    'B' => 'elastis',
                    'C' => 'konduktor',
                    'D' => 'isolator',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Karet merupakan bahan ...',
                'options' => [
                    'A' => 'magnet kuat',
                    'B' => 'sumber listrik',
                    'C' => 'konduktor listrik',
                    'D' => 'isolator listrik',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Lampu dapat menyala jika rangkaian listrik ...',
                'options' => [
                    'A' => 'tertutup',
                    'B' => 'terbuka',
                    'C' => 'tanpa sumber',
                    'D' => 'putus',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Energi listrik dapat diubah menjadi energi cahaya pada ...',
                'options' => [
                    'A' => 'baterai diam',
                    'B' => 'kabel',
                    'C' => 'lampu',
                    'D' => 'saklar terbuka',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Bagian mata yang mengatur banyaknya cahaya yang masuk adalah ...',
                'options' => [
                    'A' => 'kornea',
                    'B' => 'retina',
                    'C' => 'iris',
                    'D' => 'saraf mata',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Bagian mata yang menerima rangsangan cahaya adalah ...',
                'options' => [
                    'A' => 'lensa',
                    'B' => 'iris',
                    'C' => 'pupil',
                    'D' => 'retina',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Pupil berfungsi sebagai ...',
                'options' => [
                    'A' => 'pengatur warna mata',
                    'B' => 'penghasil air mata',
                    'C' => 'penghubung telinga',
                    'D' => 'jalan masuk cahaya ke mata',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Telinga bagian luar berfungsi menangkap ...',
                'options' => [
                    'A' => 'darah',
                    'B' => 'cahaya',
                    'C' => 'gelombang bunyi',
                    'D' => 'makanan',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Lidah merupakan alat indra untuk ...',
                'options' => [
                    'A' => 'melihat',
                    'B' => 'mencium',
                    'C' => 'mengecap',
                    'D' => 'mendengar',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Hidung merupakan alat indra untuk ...',
                'options' => [
                    'A' => 'meraba',
                    'B' => 'mencium',
                    'C' => 'mengecap',
                    'D' => 'mendengar',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Kulit merupakan alat indra untuk merasakan ...',
                'options' => [
                    'A' => 'warna',
                    'B' => 'sentuhan',
                    'C' => 'cahaya',
                    'D' => 'bunyi',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Gigi seri berfungsi untuk ...',
                'options' => [
                    'A' => 'menggiling tulang',
                    'B' => 'mengunyah makanan',
                    'C' => 'memotong makanan',
                    'D' => 'mengoyak makanan',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Gigi taring berfungsi untuk ...',
                'options' => [
                    'A' => 'menelan makanan',
                    'B' => 'mengoyak makanan',
                    'C' => 'memotong makanan',
                    'D' => 'menggiling makanan',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Gigi geraham berfungsi untuk ...',
                'options' => [
                    'A' => 'mengoyak makanan',
                    'B' => 'mencium makanan',
                    'C' => 'memotong makanan',
                    'D' => 'mengunyah makanan',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Tumbuhan hijau menghasilkan oksigen sebagai salah satu hasil ...',
                'options' => [
                    'A' => 'penguapan',
                    'B' => 'fotosintesis',
                    'C' => 'pembekuan',
                    'D' => 'pencernaan',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Keseimbangan ekosistem dapat terganggu jika ...',
                'options' => [
                    'A' => 'semua organisme hidup normal',
                    'B' => 'tumbuhan tumbuh sehat',
                    'C' => 'salah satu komponen ekosistem berlebihan atau berkurang',
                    'D' => 'air cukup',
                ],
                'correct' => 'C',
            ],
        ];

        $matematika = [
            [
                'question' => 'Berapakah hasil dari 8 - 4?',
                'options' => [
                    'A' => '5',
                    'B' => '6',
                    'C' => '3',
                    'D' => '4',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Berapakah hasil dari 9 × 5?',
                'options' => [
                    'A' => '45',
                    'B' => '47',
                    'C' => '46',
                    'D' => '44',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Berapakah hasil dari 30 ÷ 6?',
                'options' => [
                    'A' => '4',
                    'B' => '7',
                    'C' => '5',
                    'D' => '6',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Berapakah hasil dari 11 + 7?',
                'options' => [
                    'A' => '20',
                    'B' => '19',
                    'C' => '17',
                    'D' => '18',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Berapakah hasil dari 12 - 8?',
                'options' => [
                    'A' => '6',
                    'B' => '3',
                    'C' => '5',
                    'D' => '4',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Berapakah hasil dari 13 × 9?',
                'options' => [
                    'A' => '116',
                    'B' => '118',
                    'C' => '119',
                    'D' => '117',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Berapakah hasil dari 20 ÷ 10?',
                'options' => [
                    'A' => '2',
                    'B' => '1',
                    'C' => '3',
                    'D' => '4',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Berapakah hasil dari 15 + 11?',
                'options' => [
                    'A' => '25',
                    'B' => '28',
                    'C' => '27',
                    'D' => '26',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Berapakah hasil dari 16 - 3?',
                'options' => [
                    'A' => '14',
                    'B' => '15',
                    'C' => '12',
                    'D' => '13',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Berapakah hasil dari 17 × 4?',
                'options' => [
                    'A' => '70',
                    'B' => '69',
                    'C' => '68',
                    'D' => '67',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Berapakah hasil dari 30 ÷ 5?',
                'options' => [
                    'A' => '8',
                    'B' => '7',
                    'C' => '5',
                    'D' => '6',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Berapakah hasil dari 19 + 6?',
                'options' => [
                    'A' => '24',
                    'B' => '25',
                    'C' => '26',
                    'D' => '27',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Berapakah hasil dari 20 - 7?',
                'options' => [
                    'A' => '14',
                    'B' => '12',
                    'C' => '15',
                    'D' => '13',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Berapakah hasil dari 21 × 8?',
                'options' => [
                    'A' => '167',
                    'B' => '168',
                    'C' => '169',
                    'D' => '170',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Berapakah hasil dari 27 ÷ 9?',
                'options' => [
                    'A' => '2',
                    'B' => '3',
                    'C' => '5',
                    'D' => '4',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Berapakah hasil dari 23 + 10?',
                'options' => [
                    'A' => '32',
                    'B' => '33',
                    'C' => '34',
                    'D' => '35',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Berapakah hasil dari 24 - 11?',
                'options' => [
                    'A' => '12',
                    'B' => '15',
                    'C' => '13',
                    'D' => '14',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Berapakah hasil dari 25 × 3?',
                'options' => [
                    'A' => '74',
                    'B' => '76',
                    'C' => '77',
                    'D' => '75',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Berapakah hasil dari 28 ÷ 4?',
                'options' => [
                    'A' => '8',
                    'B' => '9',
                    'C' => '6',
                    'D' => '7',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Berapakah hasil dari 27 + 5?',
                'options' => [
                    'A' => '31',
                    'B' => '34',
                    'C' => '32',
                    'D' => '33',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Berapakah hasil dari 28 - 6?',
                'options' => [
                    'A' => '22',
                    'B' => '23',
                    'C' => '21',
                    'D' => '24',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Berapakah hasil dari 29 × 7?',
                'options' => [
                    'A' => '205',
                    'B' => '204',
                    'C' => '202',
                    'D' => '203',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Berapakah hasil dari 32 ÷ 8?',
                'options' => [
                    'A' => '3',
                    'B' => '6',
                    'C' => '5',
                    'D' => '4',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Berapakah hasil dari 31 + 9?',
                'options' => [
                    'A' => '41',
                    'B' => '42',
                    'C' => '40',
                    'D' => '39',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Berapakah hasil dari 32 - 10?',
                'options' => [
                    'A' => '22',
                    'B' => '21',
                    'C' => '23',
                    'D' => '24',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Berapakah hasil dari 33 × 11?',
                'options' => [
                    'A' => '363',
                    'B' => '362',
                    'C' => '364',
                    'D' => '365',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Berapakah hasil dari 24 ÷ 3?',
                'options' => [
                    'A' => '10',
                    'B' => '7',
                    'C' => '8',
                    'D' => '9',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Berapakah hasil dari 35 + 4?',
                'options' => [
                    'A' => '40',
                    'B' => '41',
                    'C' => '38',
                    'D' => '39',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Berapakah hasil dari 36 - 5?',
                'options' => [
                    'A' => '33',
                    'B' => '30',
                    'C' => '31',
                    'D' => '32',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Berapakah hasil dari 37 × 6?',
                'options' => [
                    'A' => '224',
                    'B' => '223',
                    'C' => '222',
                    'D' => '221',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Berapakah hasil dari 35 ÷ 7?',
                'options' => [
                    'A' => '6',
                    'B' => '5',
                    'C' => '7',
                    'D' => '4',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Berapakah hasil dari 39 + 8?',
                'options' => [
                    'A' => '48',
                    'B' => '49',
                    'C' => '47',
                    'D' => '46',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Berapakah hasil dari 40 - 9?',
                'options' => [
                    'A' => '30',
                    'B' => '32',
                    'C' => '31',
                    'D' => '33',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Berapakah hasil dari 41 × 10?',
                'options' => [
                    'A' => '410',
                    'B' => '409',
                    'C' => '411',
                    'D' => '412',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Berapakah hasil dari 22 ÷ 11?',
                'options' => [
                    'A' => '2',
                    'B' => '1',
                    'C' => '3',
                    'D' => '4',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Berapakah hasil dari 43 + 3?',
                'options' => [
                    'A' => '47',
                    'B' => '45',
                    'C' => '48',
                    'D' => '46',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Berapakah hasil dari 44 - 4?',
                'options' => [
                    'A' => '40',
                    'B' => '41',
                    'C' => '39',
                    'D' => '42',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Berapakah hasil dari 45 × 5?',
                'options' => [
                    'A' => '225',
                    'B' => '227',
                    'C' => '226',
                    'D' => '224',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Berapakah hasil dari 36 ÷ 6?',
                'options' => [
                    'A' => '5',
                    'B' => '7',
                    'C' => '6',
                    'D' => '8',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Berapakah hasil dari 47 + 7?',
                'options' => [
                    'A' => '54',
                    'B' => '56',
                    'C' => '55',
                    'D' => '53',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Berapakah hasil dari 1/2 + 1/4?',
                'options' => [
                    'A' => '1/4',
                    'B' => '2/3',
                    'C' => '3/4',
                    'D' => '1/3',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Berapakah hasil dari 2/3 + 1/6?',
                'options' => [
                    'A' => '2/3',
                    'B' => '1/3',
                    'C' => '1/4',
                    'D' => '5/6',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Berapakah hasil dari 3/4 + 1/8?',
                'options' => [
                    'A' => '1/4',
                    'B' => '1/3',
                    'C' => '7/8',
                    'D' => '2/3',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Berapakah hasil dari 1/3 + 1/6?',
                'options' => [
                    'A' => '1/2',
                    'B' => '1/4',
                    'C' => '1/3',
                    'D' => '2/3',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Berapakah hasil dari 2/5 + 1/5?',
                'options' => [
                    'A' => '1/3',
                    'B' => '3/5',
                    'C' => '2/3',
                    'D' => '1/4',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Berapakah hasil dari 3/5 + 1/10?',
                'options' => [
                    'A' => '1/4',
                    'B' => '1/3',
                    'C' => '2/3',
                    'D' => '7/10',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Berapakah hasil dari 1/2 + 1/3?',
                'options' => [
                    'A' => '5/6',
                    'B' => '1/3',
                    'C' => '1/4',
                    'D' => '2/3',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Berapakah hasil dari 3/4 - 1/2?',
                'options' => [
                    'A' => '2/3',
                    'B' => '3/4',
                    'C' => '1/3',
                    'D' => '1/4',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Berapakah hasil dari 5/6 - 1/3?',
                'options' => [
                    'A' => '2/3',
                    'B' => '1/2',
                    'C' => '1/4',
                    'D' => '1/3',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Berapakah hasil dari 7/8 - 1/4?',
                'options' => [
                    'A' => '5/8',
                    'B' => '2/3',
                    'C' => '1/4',
                    'D' => '1/3',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Berapakah hasil dari 4/5 - 1/5?',
                'options' => [
                    'A' => '1/4',
                    'B' => '2/3',
                    'C' => '1/3',
                    'D' => '3/5',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Berapakah hasil dari 5/6 - 1/6?',
                'options' => [
                    'A' => '1/4',
                    'B' => '1/3',
                    'C' => '3/4',
                    'D' => '2/3',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Berapakah hasil dari 3/4 - 1/4?',
                'options' => [
                    'A' => '1/4',
                    'B' => '1/3',
                    'C' => '2/3',
                    'D' => '1/2',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Berapakah hasil dari 2/3 - 1/3?',
                'options' => [
                    'A' => '2/3',
                    'B' => '1/3',
                    'C' => '1/4',
                    'D' => '3/4',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Berapakah hasil dari 1/2 + 1/6?',
                'options' => [
                    'A' => '2/3',
                    'B' => '1/3',
                    'C' => '3/4',
                    'D' => '1/4',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Berapakah hasil dari 2/7 + 3/7?',
                'options' => [
                    'A' => '1/4',
                    'B' => '1/3',
                    'C' => '5/7',
                    'D' => '2/3',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Berapakah hasil dari 4/9 - 2/9?',
                'options' => [
                    'A' => '2/3',
                    'B' => '1/4',
                    'C' => '1/3',
                    'D' => '2/9',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Berapakah hasil dari 1/5 + 2/5?',
                'options' => [
                    'A' => '1/3',
                    'B' => '3/5',
                    'C' => '2/3',
                    'D' => '1/4',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Berapakah hasil dari 7/10 - 2/10?',
                'options' => [
                    'A' => '1/3',
                    'B' => '1/2',
                    'C' => '1/4',
                    'D' => '2/3',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Berapakah hasil dari 3/8 + 1/8?',
                'options' => [
                    'A' => '2/3',
                    'B' => '1/4',
                    'C' => '1/2',
                    'D' => '1/3',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Berapakah hasil dari 5/12 + 1/6?',
                'options' => [
                    'A' => '2/3',
                    'B' => '7/12',
                    'C' => '1/3',
                    'D' => '1/4',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Berapakah hasil dari 7/12 - 1/4?',
                'options' => [
                    'A' => '1/3',
                    'B' => '1/4',
                    'C' => '3/4',
                    'D' => '2/3',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Berapakah hasil dari 2/9 + 1/3?',
                'options' => [
                    'A' => '2/3',
                    'B' => '5/9',
                    'C' => '1/4',
                    'D' => '1/3',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Berapakah hasil dari 5/8 - 1/2?',
                'options' => [
                    'A' => '1/8',
                    'B' => '1/4',
                    'C' => '2/3',
                    'D' => '1/3',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Berapakah hasil dari 3/10 + 1/5?',
                'options' => [
                    'A' => '1/2',
                    'B' => '1/4',
                    'C' => '1/3',
                    'D' => '2/3',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Berapakah hasil dari 0,5 + 0,25?',
                'options' => [
                    'A' => '0,5',
                    'B' => '0,75',
                    'C' => '1,5',
                    'D' => '1',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Berapakah hasil dari 1,2 + 0,8?',
                'options' => [
                    'A' => '1,5',
                    'B' => '1',
                    'C' => '2',
                    'D' => '0,5',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Berapakah hasil dari 2,5 - 1,25?',
                'options' => [
                    'A' => '1,25',
                    'B' => '1,5',
                    'C' => '1',
                    'D' => '0,5',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Berapakah hasil dari 3,5 + 1,5?',
                'options' => [
                    'A' => '0,5',
                    'B' => '1',
                    'C' => '5',
                    'D' => '1,5',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Berapakah hasil dari 4,2 - 0,7?',
                'options' => [
                    'A' => '0,5',
                    'B' => '1,5',
                    'C' => '3,5',
                    'D' => '1',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Berapakah hasil dari 0,75 + 0,25?',
                'options' => [
                    'A' => '1',
                    'B' => '1,5',
                    'C' => '2',
                    'D' => '0,5',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Berapakah hasil dari 2,4 × 2?',
                'options' => [
                    'A' => '4,8',
                    'B' => '1',
                    'C' => '1,5',
                    'D' => '0,5',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Berapakah hasil dari 6,4 ÷ 2?',
                'options' => [
                    'A' => '1',
                    'B' => '1,5',
                    'C' => '3,2',
                    'D' => '0,5',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Berapakah hasil dari 1,5 × 4?',
                'options' => [
                    'A' => '1,5',
                    'B' => '6',
                    'C' => '0,5',
                    'D' => '1',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Berapakah hasil dari 7,5 ÷ 3?',
                'options' => [
                    'A' => '1',
                    'B' => '0,5',
                    'C' => '2,5',
                    'D' => '1,5',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Berapakah hasil dari 10% dari 200?',
                'options' => [
                    'A' => '1',
                    'B' => '1,5',
                    'C' => '20',
                    'D' => '0,5',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Berapakah hasil dari 25% dari 80?',
                'options' => [
                    'A' => '1,5',
                    'B' => '1',
                    'C' => '20',
                    'D' => '0,5',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Berapakah hasil dari 50% dari 150?',
                'options' => [
                    'A' => '0,5',
                    'B' => '1',
                    'C' => '75',
                    'D' => '1,5',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Berapakah hasil dari 20% dari 300?',
                'options' => [
                    'A' => '1,5',
                    'B' => '60',
                    'C' => '0,5',
                    'D' => '1',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Berapakah hasil dari 75% dari 200?',
                'options' => [
                    'A' => '150',
                    'B' => '0,5',
                    'C' => '1,5',
                    'D' => '1',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Berapakah hasil dari 10% dari 500?',
                'options' => [
                    'A' => '1',
                    'B' => '50',
                    'C' => '0,5',
                    'D' => '1,5',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Berapakah hasil dari 5% dari 200?',
                'options' => [
                    'A' => '10',
                    'B' => '0,5',
                    'C' => '1',
                    'D' => '1,5',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Berapakah hasil dari 30% dari 100?',
                'options' => [
                    'A' => '1,5',
                    'B' => '0,5',
                    'C' => '30',
                    'D' => '1',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Berapakah hasil dari 40% dari 250?',
                'options' => [
                    'A' => '100',
                    'B' => '0,5',
                    'C' => '1',
                    'D' => '1,5',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Berapakah hasil dari 60% dari 150?',
                'options' => [
                    'A' => '90',
                    'B' => '1',
                    'C' => '1,5',
                    'D' => '0,5',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Berapakah hasil dari 15% dari 200?',
                'options' => [
                    'A' => '1,5',
                    'B' => '30',
                    'C' => '0,5',
                    'D' => '1',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Berapakah hasil dari 20% dari 450?',
                'options' => [
                    'A' => '90',
                    'B' => '0,5',
                    'C' => '1',
                    'D' => '1,5',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Berapakah hasil dari 25% dari 120?',
                'options' => [
                    'A' => '30',
                    'B' => '0,5',
                    'C' => '1',
                    'D' => '1,5',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Berapakah hasil dari 50% dari 90?',
                'options' => [
                    'A' => '1,5',
                    'B' => '0,5',
                    'C' => '45',
                    'D' => '1',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Berapakah hasil dari 75% dari 80?',
                'options' => [
                    'A' => '1,5',
                    'B' => '60',
                    'C' => '1',
                    'D' => '0,5',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Luas persegi dengan sisi 4 cm adalah ...',
                'options' => [
                    'A' => '16 cm²',
                    'B' => '14 cm²',
                    'C' => '18 cm²',
                    'D' => '21 cm²',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Luas persegi dengan sisi 5 cm adalah ...',
                'options' => [
                    'A' => '25 cm²',
                    'B' => '23 cm²',
                    'C' => '27 cm²',
                    'D' => '30 cm²',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Luas persegi dengan sisi 6 cm adalah ...',
                'options' => [
                    'A' => '41 cm²',
                    'B' => '34 cm²',
                    'C' => '36 cm²',
                    'D' => '38 cm²',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Luas persegi dengan sisi 7 cm adalah ...',
                'options' => [
                    'A' => '49 cm²',
                    'B' => '54 cm²',
                    'C' => '47 cm²',
                    'D' => '51 cm²',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Luas persegi dengan sisi 8 cm adalah ...',
                'options' => [
                    'A' => '66 cm²',
                    'B' => '69 cm²',
                    'C' => '62 cm²',
                    'D' => '64 cm²',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Luas persegi dengan sisi 9 cm adalah ...',
                'options' => [
                    'A' => '81 cm²',
                    'B' => '86 cm²',
                    'C' => '83 cm²',
                    'D' => '79 cm²',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Luas persegi dengan sisi 10 cm adalah ...',
                'options' => [
                    'A' => '98 cm²',
                    'B' => '105 cm²',
                    'C' => '102 cm²',
                    'D' => '100 cm²',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Luas persegi dengan sisi 12 cm adalah ...',
                'options' => [
                    'A' => '149 cm²',
                    'B' => '146 cm²',
                    'C' => '142 cm²',
                    'D' => '144 cm²',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Luas persegi dengan sisi 15 cm adalah ...',
                'options' => [
                    'A' => '230 cm²',
                    'B' => '223 cm²',
                    'C' => '225 cm²',
                    'D' => '227 cm²',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Luas persegi dengan sisi 20 cm adalah ...',
                'options' => [
                    'A' => '400 cm²',
                    'B' => '402 cm²',
                    'C' => '405 cm²',
                    'D' => '398 cm²',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Luas persegi panjang dengan panjang 8 cm dan lebar 5 cm adalah ...',
                'options' => [
                    'A' => '40 cm²',
                    'B' => '42 cm²',
                    'C' => '45 cm²',
                    'D' => '38 cm²',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Luas persegi panjang dengan panjang 10 cm dan lebar 4 cm adalah ...',
                'options' => [
                    'A' => '45 cm²',
                    'B' => '42 cm²',
                    'C' => '38 cm²',
                    'D' => '40 cm²',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Luas persegi panjang dengan panjang 12 cm dan lebar 6 cm adalah ...',
                'options' => [
                    'A' => '74 cm²',
                    'B' => '72 cm²',
                    'C' => '70 cm²',
                    'D' => '77 cm²',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Luas persegi panjang dengan panjang 15 cm dan lebar 5 cm adalah ...',
                'options' => [
                    'A' => '77 cm²',
                    'B' => '75 cm²',
                    'C' => '73 cm²',
                    'D' => '80 cm²',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Luas persegi panjang dengan panjang 20 cm dan lebar 7 cm adalah ...',
                'options' => [
                    'A' => '140 cm²',
                    'B' => '145 cm²',
                    'C' => '142 cm²',
                    'D' => '138 cm²',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Luas persegi panjang dengan panjang 9 cm dan lebar 3 cm adalah ...',
                'options' => [
                    'A' => '27 cm²',
                    'B' => '25 cm²',
                    'C' => '29 cm²',
                    'D' => '32 cm²',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Luas persegi panjang dengan panjang 14 cm dan lebar 8 cm adalah ...',
                'options' => [
                    'A' => '112 cm²',
                    'B' => '114 cm²',
                    'C' => '110 cm²',
                    'D' => '117 cm²',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Luas persegi panjang dengan panjang 11 cm dan lebar 6 cm adalah ...',
                'options' => [
                    'A' => '66 cm²',
                    'B' => '64 cm²',
                    'C' => '71 cm²',
                    'D' => '68 cm²',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Luas persegi panjang dengan panjang 16 cm dan lebar 4 cm adalah ...',
                'options' => [
                    'A' => '69 cm²',
                    'B' => '66 cm²',
                    'C' => '62 cm²',
                    'D' => '64 cm²',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Luas persegi panjang dengan panjang 18 cm dan lebar 5 cm adalah ...',
                'options' => [
                    'A' => '95 cm²',
                    'B' => '90 cm²',
                    'C' => '92 cm²',
                    'D' => '88 cm²',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Keliling persegi dengan sisi 5 cm adalah ...',
                'options' => [
                    'A' => '18 cm',
                    'B' => '20 cm',
                    'C' => '25 cm',
                    'D' => '22 cm',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Keliling persegi dengan sisi 7 cm adalah ...',
                'options' => [
                    'A' => '30 cm',
                    'B' => '33 cm',
                    'C' => '26 cm',
                    'D' => '28 cm',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Keliling persegi dengan sisi 9 cm adalah ...',
                'options' => [
                    'A' => '34 cm',
                    'B' => '38 cm',
                    'C' => '41 cm',
                    'D' => '36 cm',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Keliling persegi dengan sisi 12 cm adalah ...',
                'options' => [
                    'A' => '46 cm',
                    'B' => '48 cm',
                    'C' => '50 cm',
                    'D' => '53 cm',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Keliling persegi dengan sisi 15 cm adalah ...',
                'options' => [
                    'A' => '62 cm',
                    'B' => '65 cm',
                    'C' => '58 cm',
                    'D' => '60 cm',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Keliling persegi panjang dengan panjang 8 cm dan lebar 5 cm adalah ...',
                'options' => [
                    'A' => '26 cm',
                    'B' => '28 cm',
                    'C' => '24 cm',
                    'D' => '31 cm',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Keliling persegi panjang dengan panjang 10 cm dan lebar 4 cm adalah ...',
                'options' => [
                    'A' => '26 cm',
                    'B' => '28 cm',
                    'C' => '33 cm',
                    'D' => '30 cm',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Keliling persegi panjang dengan panjang 12 cm dan lebar 6 cm adalah ...',
                'options' => [
                    'A' => '41 cm',
                    'B' => '38 cm',
                    'C' => '36 cm',
                    'D' => '34 cm',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Keliling persegi panjang dengan panjang 15 cm dan lebar 5 cm adalah ...',
                'options' => [
                    'A' => '40 cm',
                    'B' => '45 cm',
                    'C' => '42 cm',
                    'D' => '38 cm',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Keliling persegi panjang dengan panjang 20 cm dan lebar 7 cm adalah ...',
                'options' => [
                    'A' => '54 cm',
                    'B' => '59 cm',
                    'C' => '56 cm',
                    'D' => '52 cm',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Ani memiliki 12 apel dan membeli 8 apel lagi. Jumlah apel Ani sekarang adalah ...',
                'options' => [
                    'A' => '30',
                    'B' => '20',
                    'C' => '25',
                    'D' => '15',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Budi memiliki 25 kelereng dan memberikan 7 kepada temannya. Sisa kelereng Budi adalah ...',
                'options' => [
                    'A' => '28',
                    'B' => '13',
                    'C' => '23',
                    'D' => '18',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Sebuah kelas memiliki 6 kelompok. Setiap kelompok terdiri dari 5 siswa. Jumlah siswa adalah ...',
                'options' => [
                    'A' => '40',
                    'B' => '35',
                    'C' => '30',
                    'D' => '25',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Ibu membeli 4 kantong jeruk. Setiap kantong berisi 8 jeruk. Jumlah jeruk adalah ...',
                'options' => [
                    'A' => '42',
                    'B' => '37',
                    'C' => '32',
                    'D' => '27',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Ayah memiliki Rp50.000 dan membelanjakan Rp18.000. Sisa uang ayah adalah ...',
                'options' => [
                    'A' => '32000',
                    'B' => '32005',
                    'C' => '31995',
                    'D' => '32010',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Sebuah buku seharga Rp12.000. Jika membeli 3 buku, total harganya adalah ...',
                'options' => [
                    'A' => '35995',
                    'B' => '36000',
                    'C' => '36005',
                    'D' => '36010',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Dina membaca 10 halaman setiap hari selama 5 hari. Jumlah halaman yang dibaca adalah ...',
                'options' => [
                    'A' => '60',
                    'B' => '45',
                    'C' => '55',
                    'D' => '50',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Sebuah bus membawa 40 penumpang. 12 penumpang turun. Sisa penumpang adalah ...',
                'options' => [
                    'A' => '23',
                    'B' => '33',
                    'C' => '28',
                    'D' => '38',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Ada 48 permen dibagikan sama rata kepada 6 anak. Setiap anak mendapat ... permen.',
                'options' => [
                    'A' => '18',
                    'B' => '3',
                    'C' => '8',
                    'D' => '13',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Sebuah toko memiliki 75 pensil dan menjual 25 pensil. Sisa pensil adalah ...',
                'options' => [
                    'A' => '55',
                    'B' => '60',
                    'C' => '50',
                    'D' => '45',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Rina memiliki 3 lusin pensil. Jumlah pensil Rina adalah ...',
                'options' => [
                    'A' => '46',
                    'B' => '41',
                    'C' => '31',
                    'D' => '36',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Satu minggu terdiri dari 7 hari. Berapa hari dalam 4 minggu?',
                'options' => [
                    'A' => '38',
                    'B' => '33',
                    'C' => '23',
                    'D' => '28',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Satu jam terdiri dari 60 menit. Berapa menit dalam 3 jam?',
                'options' => [
                    'A' => '180',
                    'B' => '175',
                    'C' => '185',
                    'D' => '190',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Satu meter terdiri dari 100 sentimeter. Berapa sentimeter dalam 5 meter?',
                'options' => [
                    'A' => '505',
                    'B' => '495',
                    'C' => '510',
                    'D' => '500',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Sebuah pita 120 cm dipotong menjadi 4 bagian sama panjang. Panjang tiap bagian adalah ...',
                'options' => [
                    'A' => '40',
                    'B' => '35',
                    'C' => '30',
                    'D' => '25',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Andi menabung Rp5.000 per hari selama 10 hari. Jumlah tabungannya adalah ...',
                'options' => [
                    'A' => '50010',
                    'B' => '50000',
                    'C' => '50005',
                    'D' => '49995',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Harga sebuah pensil Rp2.000. Dengan Rp10.000, pensil yang dapat dibeli adalah ...',
                'options' => [
                    'A' => '15',
                    'B' => '10',
                    'C' => '5',
                    'D' => '1',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Sebuah kotak berisi 9 baris, setiap baris 4 bola. Jumlah bola adalah ...',
                'options' => [
                    'A' => '41',
                    'B' => '31',
                    'C' => '36',
                    'D' => '46',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Ibu membuat 60 kue dan membaginya ke 5 piring sama banyak. Tiap piring berisi ...',
                'options' => [
                    'A' => '7',
                    'B' => '17',
                    'C' => '12',
                    'D' => '22',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Jarak rumah ke sekolah 2 km. Jika pergi dan pulang, jarak yang ditempuh adalah ...',
                'options' => [
                    'A' => '4',
                    'B' => '9',
                    'C' => '1',
                    'D' => '14',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Sebuah persegi panjang memiliki panjang 10 cm dan lebar 5 cm. Luasnya adalah ...',
                'options' => [
                    'A' => '60',
                    'B' => '55',
                    'C' => '50',
                    'D' => '45',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Sebuah persegi memiliki sisi 8 cm. Kelilingnya adalah ...',
                'options' => [
                    'A' => '42',
                    'B' => '32',
                    'C' => '27',
                    'D' => '37',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Harga tas Rp80.000 mendapat diskon Rp20.000. Harga setelah diskon adalah ...',
                'options' => [
                    'A' => '60000',
                    'B' => '60010',
                    'C' => '60005',
                    'D' => '59995',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Dari 100 siswa, 40 siswa mengikuti pramuka. Siswa yang tidak mengikuti pramuka adalah ...',
                'options' => [
                    'A' => '60',
                    'B' => '55',
                    'C' => '70',
                    'D' => '65',
                ],
                'correct' => 'A',
            ],
            [
                'question' => 'Sebuah bak berisi 90 liter air. Digunakan 35 liter. Sisa air adalah ...',
                'options' => [
                    'A' => '50',
                    'B' => '55',
                    'C' => '60',
                    'D' => '65',
                ],
                'correct' => 'B',
            ],
            [
                'question' => '3 kotak masing-masing berisi 12 buku. Jumlah buku seluruhnya adalah ...',
                'options' => [
                    'A' => '31',
                    'B' => '36',
                    'C' => '41',
                    'D' => '46',
                ],
                'correct' => 'B',
            ],
            [
                'question' => 'Sebuah perjalanan dimulai pukul 07.00 dan selesai pukul 09.00. Lama perjalanan adalah ...',
                'options' => [
                    'A' => '1 jam',
                    'B' => '3 jam',
                    'C' => '4 jam',
                    'D' => '2 jam',
                ],
                'correct' => 'D',
            ],
            [
                'question' => 'Sebuah kelas memiliki 32 siswa yang dibagi menjadi 4 kelompok sama banyak. Tiap kelompok berisi ...',
                'options' => [
                    'A' => '3',
                    'B' => '13',
                    'C' => '8',
                    'D' => '18',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Harga 5 roti masing-masing Rp4.000 adalah ...',
                'options' => [
                    'A' => 'Rp30.000',
                    'B' => 'Rp25.000',
                    'C' => 'Rp20.000',
                    'D' => 'Rp15.000',
                ],
                'correct' => 'C',
            ],
            [
                'question' => 'Doni memiliki 100 kartu dan kehilangan 15 kartu. Sisa kartu Doni adalah ...',
                'options' => [
                    'A' => '80',
                    'B' => '90',
                    'C' => '95',
                    'D' => '85',
                ],
                'correct' => 'D',
            ],
        ];

        $data = [
            'Bahasa Indonesia' => $bahasaIndonesia,
            'IPA' => $ipa,
            'Matematika' => $matematika,
        ];

        foreach ($data as $subjectName => $questions) {
            if (!isset($subjects[$subjectName])) {
                $this->command?->warn("Subject '{$subjectName}' tidak ditemukan. Pastikan nama subject di database sama persis.");
                continue;
            }

            $subject = $subjects[$subjectName];

            foreach ($questions as $item) {
                $question = Question::create([
                    'subject_id' => $subject->id,
                    'payload' => $item['question'],
                ]);

                foreach ($item['options'] as $option => $answerText) {
                    Answer::create([
                    'question_id' => $question->id,
                    'option' => $option,
                    'text' => $answerText,
                    'is_correct' => $option === $item['correct'],
                    ]);
                }
            }
        }
    }
}
