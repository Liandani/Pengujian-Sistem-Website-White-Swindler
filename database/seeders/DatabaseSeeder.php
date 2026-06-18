<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed Admin User
        $this->call(\Database\Seeders\AdminUserSeeder::class);

        // Seed Comics
        $categories = ['Phishing', 'Investasi Bodong', 'Social Engineering', 'Pinjaman Online'];

        foreach ($categories as $category) {
            \App\Models\Comic::create([
                'title' => 'Waspada ' . $category,
                'slug' => \Illuminate\Support\Str::slug('Waspada ' . $category),
                'description' => 'Komik edukasi tentang bahaya ' . $category,
                'cover_image' => 'https://via.placeholder.com/400x600',
                'file_path' => 'https://via.placeholder.com/800x1200',
                'category' => $category,
            ]);
        }

        // Seed Stories
        $stories = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@example.com',
                'content' => 'Saya hampir tertipu oleh link phishing yang dikirim melalui WhatsApp. Tampilannya sangat mirip dengan website bank resmi. Untungnya saya curiga karena URL-nya sedikit berbeda. Selalu periksa URL sebelum login!',
                'status' => 'approved',
                'created_at' => now()->subDays(2),
            ],
            [
                'name' => 'Siti Aminah',
                'email' => 'siti@example.com',
                'content' => 'Hati-hati dengan tawaran investasi yang menjanjikan keuntungan besar dalam waktu singkat. Saya pernah kehilangan uang tabungan karena tergiur investasi bodong. Cek legalitasnya di OJK sebelum berinvestasi.',
                'status' => 'approved',
                'created_at' => now()->subDays(5),
            ],
            [
                'name' => 'Rizky Pratama',
                'email' => 'rizky@example.com',
                'content' => 'Modus penipuan "teman minta tolong" di media sosial semakin marak. Akun teman saya di-hack dan pelaku meminta transfer uang. Konfirmasi langsung ke teman yang bersangkutan lewat telepon sebelum mengirim uang.',
                'status' => 'approved',
                'created_at' => now()->subWeek(),
            ],
        ];

        foreach ($stories as $story) {
            \App\Models\Story::create($story);
        }
    }
}
