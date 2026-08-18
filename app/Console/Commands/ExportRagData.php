<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Profile;
use App\Models\Official;
use App\Models\Lingkungan;
use App\Models\Agenda;
use App\Models\Article;
use App\Models\Potential;
use App\Models\Demographic;
use Illuminate\Support\Facades\Storage;

class ExportRagData extends Command
{
    protected $signature = 'rag:export';
    protected $description = 'Eksport semua data dinamis dari database menjadi format JSON untuk RAG chatbot';

    public function handle()
    {
        $data = [];
        $idCounter = 1; // Mulai dari ID 1, atau bisa melanjutkan dari data statis

        // 1. Ambil Profil (Sejarah dll)
        $profiles = Profile::all();
        foreach ($profiles as $p) {
            $data[] = [
                'id' => $idCounter++,
                'judul' => 'Profil / ' . ucfirst(str_replace('_', ' ', $p->key)),
                'isi' => strip_tags($p->content)
            ];
        }

        // 2. Ambil SOTK (Pejabat)
        $officials = Official::orderBy('order_number')->get();
        foreach ($officials as $o) {
            $data[] = [
                'id' => $idCounter++,
                'judul' => 'Struktur Organisasi: ' . $o->position,
                'isi' => "Nama: {$o->name}. Jabatan: {$o->position}."
            ];
        }

        // 3. Ambil Lingkungan
        $lingkungans = Lingkungan::all();
        foreach ($lingkungans as $l) {
            $data[] = [
                'id' => $idCounter++,
                'judul' => 'Informasi Lingkungan: ' . $l->name,
                'isi' => "Lingkungan {$l->name}. Populasi: {$l->population}. Luas Area: {$l->area_size}. Mata Pencaharian: {$l->livelihood}. Deskripsi: " . strip_tags($l->description)
            ];
        }

        // 4. Ambil Demografi
        $demo = Demographic::first();
        if ($demo) {
            $data[] = [
                'id' => $idCounter++,
                'judul' => 'Data Demografi Kependudukan Sirindu',
                'isi' => "Total Penduduk: {$demo->total_population}. Laki-laki: {$demo->male_population}. Perempuan: {$demo->female_population}. Total Kepala Keluarga (KK): {$demo->total_families}."
            ];
        }

        // 5. Ambil Agenda
        $agendas = Agenda::all();
        foreach ($agendas as $a) {
            $data[] = [
                'id' => $idCounter++,
                'judul' => 'Agenda Kegiatan: ' . $a->title,
                'isi' => "Kegiatan '{$a->title}' dilaksanakan pada tanggal {$a->date} di {$a->location} pada pukul {$a->time} WIB. Deskripsi: " . strip_tags($a->description)
            ];
        }

        // 6. Ambil Potensi & UMKM
        $potentials = Potential::all();
        foreach ($potentials as $p) {
            $data[] = [
                'id' => $idCounter++,
                'judul' => 'Potensi Desa / UMKM: ' . $p->title,
                'isi' => "Kategori: {$p->category}. Judul: {$p->title}. Deskripsi: " . strip_tags($p->description)
            ];
        }

        // 7. Ambil Berita (Artikel)
        $articles = Article::all();
        foreach ($articles as $a) {
            $data[] = [
                'id' => $idCounter++,
                'judul' => 'Berita Kelurahan: ' . $a->title,
                'isi' => "Judul Berita: {$a->title}. Tanggal Publikasi: {$a->published_at}. Isi: " . strip_tags($a->content)
            ];
        }

        // Simpan ke file JSON di dalam folder public
        $filePath = public_path('rag_data.json');
        file_put_contents($filePath, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        $this->info("Data berhasil dieksport ke: {$filePath} dengan total " . count($data) . " item.");
    }
}
