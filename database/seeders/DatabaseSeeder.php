<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Doctor;
use App\Models\Pet;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin klinik
        User::create([
            'name' => 'Admin KHP Vet',
            'email' => 'admin@khpvet.test',
            'phone' => '081200000000',
            'role' => 'admin',
            'password' => 'password',
        ]);

        // Dokter + jadwal (Senin–Sabtu)
        $doctors = [
            ['drh. Bunga Putri', 'Dokter Umum', 'Berpengalaman menangani kucing dan anjing, fokus pada pemeriksaan rutin dan penyakit kulit.', [1, 2, 3, 4, 5], '09:00', '15:00'],
            ['drh. Rizky Mahavan', 'Dokter Umum', 'Menangani kasus pencernaan, infeksi, dan perawatan hewan senior.', [1, 3, 5, 6], '10:00', '17:00'],
            ['drh. Sari Anggraini', 'Vaksinasi & Grooming', 'Spesialis program vaksinasi dan perawatan bulu serta kuku.', [2, 4, 6], '08:00', '14:00'],
        ];

        foreach ($doctors as [$name, $spec, $bio, $days, $start, $end]) {
            $d = Doctor::create(['name' => $name, 'specialization' => $spec, 'bio' => $bio]);
            foreach ($days as $day) {
                $d->schedules()->create([
                    'day_of_week' => $day, 'start_time' => $start, 'end_time' => $end, 'slot_minutes' => 30,
                ]);
            }
        }

        // Pemilik contoh
        $owner = User::create([
            'name' => 'Nadhilah Putri',
            'email' => 'nadhila@khpvet.test',
            'phone' => '081234567890',
            'role' => 'owner',
            'password' => 'password',
        ]);

        $milo = Pet::create(['user_id' => $owner->id, 'name' => 'Milo', 'species' => 'Kucing', 'breed' => 'Persia', 'gender' => 'Jantan', 'age' => '2 tahun']);
        Pet::create(['user_id' => $owner->id, 'name' => 'Bruno', 'species' => 'Anjing', 'breed' => 'Golden Retriever', 'gender' => 'Jantan', 'age' => '3 tahun']);

        // Kunjungan selesai (contoh untuk fitur penilaian)
        Booking::create([
            'code' => 'BK-2026-0001',
            'user_id' => $owner->id, 'pet_id' => $milo->id, 'doctor_id' => 1,
            'booking_date' => now()->subDays(14)->toDateString(), 'booking_time' => '10:00',
            'complaint' => 'Milo kurang nafsu makan dan sering muntah.',
            'status' => 'completed', 'queue_number' => 'A-004',
            'doctor_notes' => 'Gangguan lambung ringan. Diberi obat lambung, makan porsi kecil tapi sering. Kontrol bila belum membaik dalam 3 hari.',
            'completed_at' => now()->subDays(14),
        ]);

        // Kunjungan yang akan datang (disetujui)
        $next = now()->next('Monday');
        Booking::create([
            'code' => 'BK-2026-0002',
            'user_id' => $owner->id, 'pet_id' => $milo->id, 'doctor_id' => 1,
            'booking_date' => $next->toDateString(), 'booking_time' => '10:00',
            'complaint' => 'Kontrol lanjutan dan vaksin tahunan.',
            'status' => 'approved', 'queue_number' => 'A-012',
        ]);
    }
}
