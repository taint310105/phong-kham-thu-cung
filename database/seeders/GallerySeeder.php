<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $galleries = [
            // Banners (type: banner)
            [
                'title' => 'Phòng khám Thú cưng - Chăm sóc tốt nhất cho bạn nhỏ',
                'image_path' => 'galleries/banner-1.jpg',
                'type' => 'banner',
                'link_url' => '/dat-lich',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Đội ngũ bác sĩ giàu kinh nghiệm - Tận tâm chữa bệnh',
                'image_path' => 'galleries/banner-2.jpg',
                'type' => 'banner',
                'link_url' => '/doi-ngu-bac-si',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Dịch vụ Spa & Chăm sóc lông chuyên nghiệp',
                'image_path' => 'galleries/banner-3.jpg',
                'type' => 'banner',
                'link_url' => '/dich-vu/spa-cham-soc-long',
                'sort_order' => 3,
                'is_active' => true,
            ],

            // Gallery images (type: gallery)
            [
                'title' => 'Phòng khám hiện đại, thiết bị y tế tiên tiến',
                'image_path' => 'galleries/gallery-1.jpg',
                'type' => 'gallery',
                'link_url' => null,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Phòng khám bệnh sạch đẹp, thoáng mát',
                'image_path' => 'galleries/gallery-2.jpg',
                'type' => 'gallery',
                'link_url' => null,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Phòng phẫu thuật vô trùng chuẩn y tế',
                'image_path' => 'galleries/gallery-3.jpg',
                'type' => 'gallery',
                'link_url' => null,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Khu vực chờ thân thiện, không gian chơi cho thú cưng',
                'image_path' => 'galleries/gallery-4.jpg',
                'type' => 'gallery',
                'link_url' => null,
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($galleries as $gallery) {
            Gallery::create($gallery);
        }
    }
}