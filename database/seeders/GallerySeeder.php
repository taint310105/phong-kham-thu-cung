<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * These records mirror the live production data (2 banners + 4 gallery
     * images already stored in storage/app/public) so that running
     * `php artisan migrate:fresh --seed` never wipes the clinic's media.
     */
    public function run(): void
    {
        $galleries = [
            // Banners (type: banner) - kept in sync with production
            [
                'title' => 'Chăm sóc tận tâm cho người bạn bốn chân của bạn',
                'image_path' => 'banners/hero-clinic-dog.jpg',
                'type' => 'banner',
                'link_url' => null,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Đồng hành cùng sức khỏe thú cưng mỗi ngày',
                'image_path' => 'banners/hero-clinic-cat.jpg',
                'type' => 'banner',
                'link_url' => null,
                'sort_order' => 2,
                'is_active' => true,
            ],

            // Gallery images (type: gallery) - kept in sync with production
            [
                'title' => 'Khu vực tiếp đón',
                'image_path' => 'gallery/reception.jpg',
                'type' => 'gallery',
                'link_url' => null,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Phòng khám bệnh',
                'image_path' => 'gallery/exam-room.jpg',
                'type' => 'gallery',
                'link_url' => null,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Spa & chăm sóc lông',
                'image_path' => 'gallery/grooming.jpg',
                'type' => 'gallery',
                'link_url' => null,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Phòng phẫu thuật',
                'image_path' => 'gallery/surgery.jpg',
                'type' => 'gallery',
                'link_url' => null,
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($galleries as $gallery) {
            Gallery::updateOrCreate(
                ['image_path' => $gallery['image_path'], 'type' => $gallery['type']],
                $gallery
            );
        }
    }
}
