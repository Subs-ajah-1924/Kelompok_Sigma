<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            ['question' => 'Bagaimana cara membuat tugas baru?', 'answer' => 'Buka menu Tugas, klik tombol Tambah Tugas, lalu isi judul, mata kuliah, deadline, tingkat kesulitan, dan deskripsi tugas.', 'sort_order' => 1],
            ['question' => 'Bagaimana cara mengubah status tugas?', 'answer' => 'Status tugas dapat diubah dari halaman Tugas atau Kanban menjadi Belum Dimulai, Sedang Dikerjakan, atau Selesai.', 'sort_order' => 2],
            ['question' => 'Bagaimana cara menggunakan fitur Kanban?', 'answer' => 'Buka menu Kanban untuk melihat tugas berdasarkan status. Kamu dapat memindahkan tugas antar kolom untuk memperbarui progresnya.', 'sort_order' => 3],
            ['question' => 'Bagaimana cara bergabung ke kolaborasi?', 'answer' => 'Buka menu Kolaborasi, lalu gunakan kode atau undangan grup yang diberikan oleh pemilik grup.', 'sort_order' => 4],
            ['question' => 'Bagaimana cara mengubah tema tampilan?', 'answer' => 'Gunakan tombol Light/Dark di bagian bawah sidebar untuk mengganti tema tampilan TasKuy.', 'sort_order' => 5],
            ['question' => 'Bagaimana cara mengirim laporan kendala?', 'answer' => 'Buka menu Pusat Bantuan, isi kategori, subjek, dan deskripsi kendala. Kamu juga dapat melampirkan screenshot jika diperlukan.', 'sort_order' => 6],
            ['question' => 'Berapa lama laporan bantuan diproses?', 'answer' => 'Admin akan meninjau laporan secara berkala. Status laporan dapat dilihat pada halaman Pusat Bantuan dan akan berubah menjadi Diproses atau Selesai.', 'sort_order' => 7],
            ['question' => 'Apa yang harus dilakukan jika lupa password?', 'answer' => 'Gunakan fitur Lupa Password pada halaman login dan ikuti instruksi pemulihan yang dikirimkan ke email akunmu.', 'sort_order' => 8],
        ];

        foreach ($faqs as $faq) {
            Faq::updateOrCreate(['question' => $faq['question']], $faq + ['is_published' => true]);
        }
    }
}
