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
        $customers = [
            // lananh.vo@gmail.com - 2 pets
            [
                'email' => 'lananh.vo@gmail.com',
                'pets' => [
                    ['name' => 'Bé Bông', 'species' => 'Chó', 'breed' => 'Poodle Toy', 'age' => '24 tháng', 'weight' => 3.5, 'gender' => 'female', 'notes' => 'Dị ứng với thịt bò, tiền sử viêm tai giữa.', 'image' => 'pets/be-bong.jpg'],
                    ['name' => 'Miu Miu', 'species' => 'Mèo', 'breed' => 'Anh lông ngắn', 'age' => '18 tháng', 'weight' => 4.2, 'gender' => 'female', 'notes' => 'Không dị ứng, đã triệt sản.', 'image' => 'pets/miu-miu.jpg'],
                ],
            ],
            // quocbao.dang@gmail.com - 2 pets
            [
                'email' => 'quocbao.dang@gmail.com',
                'pets' => [
                    ['name' => 'Cậu Vàng', 'species' => 'Chó', 'breed' => 'Corgi Pembroke', 'age' => '30 tháng', 'weight' => 12.0, 'gender' => 'male', 'notes' => 'Dễ bị béo phì, cần kiểm soát khẩu phần ăn.', 'image' => 'pets/cau-vang.jpg'],
                    ['name' => 'Lu Lu', 'species' => 'Chó', 'breed' => 'Golden Retriever', 'age' => '12 tháng', 'weight' => 22.5, 'gender' => 'female', 'notes' => 'Năng động, hay bị bong gân khi chạy nhảy mạnh.', 'image' => 'pets/lu-lu.jpg'],
                ],
            ],
            // maiphuong.huynh@gmail.com - 1 pet
            [
                'email' => 'maiphuong.huynh@gmail.com',
                'pets' => [
                    ['name' => 'Bánh Bao', 'species' => 'Mèo', 'breed' => 'Ba Tư', 'age' => '36 tháng', 'weight' => 5.0, 'gender' => 'male', 'notes' => 'Mèo lớn tuổi, cần theo dõi thận và đái tháo đường.', 'image' => 'pets/banh-bao.jpg'],
                ],
            ],
            // tuan.tran@gmail.com - 2 pets
            [
                'email' => 'tuan.tran@gmail.com',
                'pets' => [
                    ['name' => 'Su', 'species' => 'Chó', 'breed' => 'Shiba Inu', 'age' => '20 tháng', 'weight' => 10.2, 'gender' => 'male', 'notes' => 'Bướng bỉnh, khó tắm, cần nhẹ nhàng.', 'image' => 'pets/su.jpg'],
                    ['name' => 'Kem', 'species' => 'Mèo', 'breed' => 'Munchkin', 'age' => '10 tháng', 'weight' => 2.8, 'gender' => 'female', 'notes' => 'Chân ngắn, cần chú ý khớp háng.', 'image' => 'pets/kem.jpg'],
                ],
            ],
            // thuha.nguyen@gmail.com - 1 pet
            [
                'email' => 'thuha.nguyen@gmail.com',
                'pets' => [
                    ['name' => 'Lucky', 'species' => 'Chó', 'breed' => 'Golden Retriever', 'age' => '8 tháng', 'weight' => 18.0, 'gender' => 'male', 'notes' => 'Chó con đang tuổi ăn, cần tiêm nhắc mũi 2.', 'image' => 'pets/lucky.jpg'],
                ],
            ],
            // minhkhang.pham@gmail.com - 2 pets
            [
                'email' => 'minhkhang.pham@gmail.com',
                'pets' => [
                    ['name' => 'Milo', 'species' => 'Mèo', 'breed' => 'Scottish Fold', 'age' => '16 tháng', 'weight' => 4.0, 'gender' => 'male', 'notes' => 'Tai cụp, cần vệ sinh tai thường xuyên.', 'image' => 'pets/milo.jpg'],
                    ['name' => 'Nana', 'species' => 'Chó', 'breed' => 'Pomeranian', 'age' => '14 tháng', 'weight' => 3.0, 'gender' => 'female', 'notes' => 'Lông dày, dễ rụng, cần chải lông hàng ngày.', 'image' => 'pets/nana.jpg'],
                ],
            ],
            // hongnhung.le@gmail.com - 1 pet
            [
                'email' => 'hongnhung.le@gmail.com',
                'pets' => [
                    ['name' => 'Cherry', 'species' => 'Mèo', 'breed' => 'Ragdoll', 'age' => '22 tháng', 'weight' => 6.5, 'gender' => 'female', 'notes' => 'Mèo Ragdoll hiền lành, mắt xanh, dễ béo phì.', 'image' => 'pets/cherry.jpg'],
                ],
            ],
            // hoangnam@gmail.com - 2 pets
            [
                'email' => 'hoangnam@gmail.com',
                'pets' => [
                    ['name' => 'Max', 'species' => 'Chó', 'breed' => 'Labrador', 'age' => '28 tháng', 'weight' => 28.0, 'gender' => 'male', 'notes' => 'Ăn khỏe, cần vận động nhiều, dễ tăng cân.', 'image' => 'pets/max.jpg'],
                    ['name' => 'Bella', 'species' => 'Mèo', 'breed' => 'Bengal', 'age' => '15 tháng', 'weight' => 3.8, 'gender' => 'female', 'notes' => 'Năng động, hay leo trèo, cần môi trường kích thích.', 'image' => 'pets/bella.jpg'],
                ],
            ],
            // thanhtam.bui@gmail.com - 1 pet
            [
                'email' => 'thanhtam.bui@gmail.com',
                'pets' => [
                    ['name' => 'Sữa', 'species' => 'Mèo', 'breed' => 'Anh lông ngắn', 'age' => '6 tháng', 'weight' => 2.5, 'gender' => 'female', 'notes' => 'Mèo con, sắp đến tuổi tiêm phòng mũi 1.', 'image' => 'pets/sua.jpg'],
                ],
            ],
            // huuphuoc.do@gmail.com - 1 pet
            [
                'email' => 'huuphuoc.do@gmail.com',
                'pets' => [
                    ['name' => 'Brownie', 'species' => 'Chó', 'breed' => 'Dachshund', 'age' => '40 tháng', 'weight' => 7.5, 'gender' => 'male', 'notes' => 'Chó lạp xưởng, cần chú ý cột sống, tránh nhảy cao.', 'image' => 'pets/brownie.jpg'],
                ],
            ],
        ];

        foreach ($customers as $customerData) {
            $customer = User::where('email', $customerData['email'])->first();
            if (!$customer) continue;

            foreach ($customerData['pets'] as $petData) {
                Pet::updateOrCreate(
                    ['user_id' => $customer->id, 'name' => $petData['name']],
                    $petData
                );
            }
        }
    }
}
