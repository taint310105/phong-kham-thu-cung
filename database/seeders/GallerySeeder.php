<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * 3 hero banners (1600x900) + 6 gallery images (800x600) generated with
     * the web-assets skill, brand palette teal #0D9488 / warm orange #EA580C.
     */
    public function run(): void
    {
        $galleries = [
            // Banners (type: banner) - 1600x900
            [
                'title' => 'Chăm sóc tận tâm cho người bạn bốn chân của bạn',
                'image_path' => 'banners/hero-vet-dog.jpg',
                'type' => 'banner',
                'link_url' => null,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Khám bệnh nhẹ nhàng cho mèo yêu của bạn',
                'image_path' => 'banners/hero-cat-checkup.jpg',
                'type' => 'banner',
                'link_url' => null,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Đội ngũ bác sĩ tận tâm, yêu thương thú cưng',
                'image_path' => 'banners/hero-clinic-team.jpg',
                'type' => 'banner',
                'link_url' => null,
                'sort_order' => 3,
                'is_active' => true,
            ],

            // Gallery images (type: gallery) - 800x600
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
                'title' => 'Phòng phẫu thuật hiện đại',
                'image_path' => 'gallery/surgery.jpg',
                'type' => 'gallery',
                'link_url' => null,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Khu vực Spa & Chăm sóc lông',
                'image_path' => 'gallery/grooming.jpg',
                'type' => 'gallery',
                'link_url' => null,
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'Phòng xét nghiệm',
                'image_path' => 'gallery/lab.jpg',
                'type' => 'gallery',
                'link_url' => null,
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'title' => 'Khu vực chờ thoải mái',
                'image_path' => 'gallery/waiting.jpg',
                'type' => 'gallery',
                'link_url' => null,
                'sort_order' => 6,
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
