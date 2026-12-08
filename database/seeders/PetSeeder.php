<?php

namespace Database\Seeders;

use App\Models\Pet;
use App\Models\User;
use Illuminate\Database\Seeder;

class PetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lanAnh = User::where('email', 'lananh.vo@gmail.com')->first();
        $quocBao = User::where('email', 'quocbao.dang@gmail.com')->first();
        $maiPhuong = User::where('email', 'maiphuong.huynh@gmail.com')->first();

        if ($lanAnh) {
            Pet::create([
                'user_id' => $lanAnh->id,
                'name' => 'Bé Bông',
                'species' => 'Chó',
                'breed' => 'Poodle Toy',
                'age' => '24 tháng',
                'weight' => 3.5,
                'gender' => 'female',
                'notes' => 'Dị ứng với thịt bò, tiền sử viêm tai giữa.',
                'image' => 'pets/be-bong.jpg',
            ]);

            Pet::create([
                'user_id' => $lanAnh->id,
                'name' => 'Miu Miu',
                'species' => 'Mèo',
                'breed' => 'Anh lông ngắn',
                'age' => '18 tháng',
                'weight' => 4.2,
                'gender' => 'female',
                'notes' => 'Không dị ứng, đã triệt sản.',
                'image' => 'pets/miu-miu.jpg',
            ]);
        }

        if ($quocBao) {
            Pet::create([
                'user_id' => $quocBao->id,
                'name' => 'Cậu Vàng',
                'species' => 'Chó',
                'breed' => 'Corgi Pembroke',
                'age' => '30 tháng',
                'weight' => 12.0,
                'gender' => 'male',
                'notes' => 'Dễ bị béo phì, cần kiểm soát khẩu phần ăn.',
                'image' => 'pets/cau-vang.jpg',
            ]);

            Pet::create([
                'user_id' => $quocBao->id,
                'name' => 'Lu Lu',
                'species' => 'Chó',
                'breed' => 'Golden Retriever',
                'age' => '12 tháng',
                'weight' => 22.5,
                'gender' => 'female',
                'notes' => 'Năng động, hay bị bong gân khi chạy nhảy mạnh.',
                'image' => 'pets/lu-lu.jpg',
            ]);
        }

        if ($maiPhuong) {
            Pet::create([
                'user_id' => $maiPhuong->id,
                'name' => 'Bánh Bao',
                'species' => 'Mèo',
                'breed' => 'Ba Tư',
                'age' => '36 tháng',
                'weight' => 5.0,
                'gender' => 'male',
                'notes' => 'Mèo lớn tuổi, cần theo dõi thận và đái tháo đường.',
                'image' => 'pets/banh-bao.jpg',
            ]);
        }
    }
}