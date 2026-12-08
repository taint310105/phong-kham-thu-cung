<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@phongkhamthucung.nauto.io.vn')->first();
        $khang = User::where('email', 'bs.khang@phongkhamthucung.nauto.io.vn')->first();

        $posts = [
            [
                'author_id' => $khang?->id ?? $admin?->id,
                'category' => 'Chăm sóc chó mèo',
                'title' => 'Cách chăm sóc chó Poodle Toy khỏe mạnh và đẹp lông',
                'slug' => 'cach-cham-soc-cho-poodle-toy-khoe-manh-dep-long',
                'excerpt' => 'Chó Poodle Toy là giống chó nhỏ xíu, thông minh và rất dễ thương. Bài viết chia sẻ kinh nghiệm chăm sóc, dinh dưỡng, vệ sinh và huấn luyện Poodle Toy từ giai đoạn chó con đến trưởng thành.',
                'content' => '<h2>Giới thiệu về chó Poodle Toy</h2>
<p>Chó Poodle Toy (Toy Poodle) là phiên bản nhỏ nhất trong dòng giống Poodle, với chiều cao dưới 25cm và cân nặng từ 2-4kg. Chúng được biết đến với trí tuệ cao (xếp hạng 2 trong các giống chó thông minh nhất), lông xoăn ít rụng và tính cách vui vẻ, thân thiện.</p>

<h2>Dinh dưỡng cho Poodle Toy</h2>
<h3>Chó con (2-12 tháng)</h3>
<ul>
<li>Cho ăn 3-4 bữa/ngày</li>
<li>Thức ăn chuyên dụng cho chó con giống nhỏ (high protein, DHA)</li>
<li>Bổ sung canxi, vitamin cho xương khớp phát triển</li>
</ul>
<h3>Chó trưởng thành (>12 tháng)</h3>
<ul>
<li>Cho ăn 2 bữa/ngày (sáng - chiều)</li>
<li>Thức ăn cân bằng: Protein 25-30%, Fat 12-15%</li>
<li>Kiểm soát cân nặng để tránh béo phì</li>
</ul>

<h2>Vệ sinh & Chăm sóc lông</h2>
<ul>
<li>Chải lông hàng ngày để tránh rối, bong gọn</li>
<li>Gội 1-2 tuần/lần với dầu gội chuyên dụng thú y</li>
<li>Cắt tỉa lông 6-8 tuần/lần tại spa thú y uy tín</li>
<li>Vệ sinh tai, răng, cắt móng định kỳ</li>
</ul>

<h2>Tiêm phòng & Khám sức khỏe định kỳ</h2>
<ul>
<li>Tiêm 5 bệnh: Mũi 1 lúc 6-8 tuần, mũi 2 sau 3-4 tuần, nhắc hàng năm</li>
<li>Tiêm dại: Từ 3 tháng tuổi, nhắc hàng năm</li>
<li>Khám tổng quát 6 tháng/lần</li>
<li>Tẩy giun 3 tháng/lần</li>
</ul>

<h2>Huấn luyện & Vận động</h2>
<p>Poodle Toy rất thông minh, dễ dạy. Nên huấn luyện từ sớm: đi vệ sinh đúng chỗ, các lệnh cơ bản (ngồi, nằm, đứng, về). Cần vận động 30-45 phút/ngày (dạo phố, chơi đồ chơi).</p>

<h2>Bệnh lý thường gặp</h2>
<ul>
<li>Trượt khớp gối (Patellar luxation)</li>
<li>Bệnh nha khoa (răng sâu, viêm nha chu)</li>
<li>Bệnh da (dị ứng, nấm, kí sinh trùng)</li>
<li>Suy giảm thị lực (Cataract, PRA) khi già</li>
</ul>

<p><strong>Lời khuyên:</strong> Mang Poodle Toy đi khám định kỳ tại <a href="https://phongkhamthucung.nauto.io.vn">Phòng khám Thú cưng</a> để phát hiện sớm và điều trị kịp thời các bệnh lý.</p>',
                'thumbnail' => 'posts/poodle-toy-care.jpg',
                'meta_title' => 'Cách chăm sóc chó Poodle Toy khỏe mạnh, đẹp lông từ A-Z',
                'meta_description' => 'Hướng dẫn chi tiết chăm sóc chó Poodle Toy: dinh dưỡng, vệ sinh lông, tiêm phòng, huấn luyện và phòng bệnh. Kinh nghiệm nuôi Poodle Toy khỏe mạnh, đẹp.',
                'meta_keywords' => 'chăm sóc Poodle Toy, nuôi Poodle Toy, dinh dưỡng Poodle, tiêm phòng Poodle, vệ sinh Poodle',
                'status' => 'published',
                'views_count' => 1250,
                'published_at' => Carbon::today()->subDays(10),
            ],
            [
                'author_id' => $khang?->id ?? $admin?->id,
                'category' => 'Dinh dưỡng',
                'title' => 'Thực đơn dinh dưỡng cho mèo Anh lông ngắn theo từng giai đoạn',
                'slug' => 'thuc-don-dinh-duong-cho-meo-anh-long-ngan-theo-tung-giai-doan',
                'excerpt' => 'Mèo Anh lông ngắn (British Shorthair) có cơ thể chắc nịch, dễ béo phì. Bài viết cung cấp thực đơn dinh dưỡng khoa học cho mèo Anh từ lúc con, trưởng thành đến già, giúp mèo khỏe mạnh, lông mượt.',
                'content' => '<h2>Đặc điểm dinh dưỡng của mèo Anh lông ngắn</h2>
<p>Mèo Anh lông ngắn (British Shorthair) có cơ thể tròn trịa, cơ bắp phát triển tốt nhưng ít vận động, rất dễ béo phì. Hệ tiêu hóa nhạy cảm, cần chế độ ăn uống được kiểm soát chặt chẽ.</p>

<h2>Giai đoạn mèo con (2-12 tháng)</h2>
<h3>Nhu cầu dinh dưỡng</h3>
<ul>
<li>Protein cao: 35-40% (thịt tươi, cá, trứng)</li>
<li>Fat: 18-20% (năng lượng cho sự phát triển)</li>
<li>Canxi/Phosphor tỷ lệ 1.2:1 cho xương răng</li>
<li>DHA, EPA cho não bộ và thị lực</li>
</ul>
<h3>Thực đơn gợi ý</h3>
<ul>
<li>2-3 tháng: 4 bữa/ngày, pate mèo con + sữa bột mèo</li>
<li>3-6 tháng: 3 bữa/ngày, hạt mèo con (Royal Canin Kitten, Orijen Kitten) + thịt uống hấp</li>
<li>6-12 tháng: 2-3 bữa/ngày, chuyển dần sang hạt mèo lớn</li>
</ul>

<h2>Giai đoạn trưởng thành (1-7 tuổi)</h2>
<h3>Nhu cầu dinh dưỡng</h3>
<ul>
<li>Protein: 30-35%</li>
<li>Fat: 12-15% (kiểm soát cân nặng)</li>
<li>Chất xơ: 3-5% (hỗ trợ tiêu hóa, phòng táo bón)</li>
<li>L-carnitine: đốt cháy mỡ</li>
</ul>
<h3>Thực đơn gợi ý</h3>
<ul>
<li>Hạt mèo trưởng thành giống lớn (Royal Canin British Shorthair, Hills Adult)</li>
<li>Bổ sung: thịt bò/gà uống hấp 2-3 lần/tuần, trứng gà 1-2 quả/tuần</li>
<li>Rau củ an toàn: bí đỏ, cà rốt hấp nhuyễn (ít lượng)</li>
<li>Uống đủ nước: 50-60ml/kg/ngày</li>
</ul>

<h2>Giai đoạn già (>7 tuổi)</h2>
<h3>Nhu cầu dinh dưỡng</h3>
<ul>
<li>Protein chất lượng cao, dễ tiêu hóa: 35%</li>
<li>Fat giảm: 10-12%</li>
<li>Glucosamine, Chondroitin: bảo vệ xương khớp</li>
<li>Antioxidant (Vitamin E, C, Selenium): tăng cường miễn dịch</li>
<li>Omega-3: chống viêm, tốt cho thận, tim</li>
</ul>
<h3>Thực đơn gợi ý</h3>
<ul>
<li>Hạt mèo già (Senior) dễ nhai, dễ tiêu</li>
<li>Chia nhỏ: 3-4 bữa/ngày</li>
<li>Bổ sung thực phẩm úm (pate, mousse) tăng hấp thu nước</li>
<li>Kiểm tra huyết áp, thận 6 tháng/lần</li>
</ul>

<h2>Lưu ý quan trọng</h2>
<ul>
<li>KHÔNG cho ăn: sô-cô-la, tỏi/hành, nho/nho khô, xồng hột, cà phê, rượu, xương gà</li>
<li>Cân nặng lý tưởng: Đực 4.5-7kg, Cái 3.5-5.5kg</li>
<li>Đổi thức ăn từ từ trong 7-10 ngày</li>
<li>Mang đi khám dinh dưỡng định kỳ tại phòng khám thú y</li>
</ul>

<p>Tư vấn dinh dưỡng chi tiết cho mèo Anh lông ngắn, hãy đặt lịch khám tại <a href="https://phongkhamthucung.nauto.io.vn">Phòng khám Thú cưng</a>.</p>',
                'thumbnail' => 'posts/british-shorthair-nutrition.jpg',
                'meta_title' => 'Thực đơn dinh dưỡng mèo Anh lông ngắn theo độ tuổi - Chuẩn khoa học',
                'meta_description' => 'Hướng dẫn chế độ ăn uống khoa học cho mèo Anh lông ngắn từ con đến già: Protein, Fat, Vitamin, khoáng chất. Phòng béo phì, bệnh thận, xương khớp cho mèo British Shorthair.',
                'meta_keywords' => 'dinh dưỡng mèo Anh, ăn gì cho mèo British Shorthair, thực đơn mèo Anh, mèo Anh béo phì',
                'status' => 'published',
                'views_count' => 980,
                'published_at' => Carbon::today()->subDays(5),
            ],
            [
                'author_id' => $khang?->id ?? $admin?->id,
                'category' => 'Lịch tiêm phòng',
                'title' => 'Lịch tiêm phòng chuẩn cho chó mèo tại Việt Nam 2024',
                'slug' => 'lich-tiem-phong-chuan-cho-cho-meo-tai-viet-nam-2024',
                'excerpt' => 'Lịch tiêm phòng đầy đủ, chính xác cho chó và mèo theo khuyến nghị Bộ Y tế và Hội Thú y Việt Nam. Bao gồm vắc-xin 5 bệnh, 3 bệnh, dại, và các lưu ý quan trọng trước/sau tiêm.',
                'content' => '<h2>Tầm quan trọng của tiêm phòng</h2>
<p>Tiêm phòng là biện pháp hiệu quả nhất bảo vệ thú cưng khỏi các bệnh truyền nhiễm nguy hiểm, tử vong cao. Tại Việt Nam, các bệnh phổ biến: Carre, Parvovirus, Leptospirosis (chó); Panleukopenia, Herpes, Calicivirus (mèo); Dại (cả hai).</p>

<h2>Lịch tiêm phòng cho CHÓ</h2>
<table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse:collapse;">
<thead>
<tr><th>Tuổi</th><th>Vắc-xin</th><th>Bệnh phòng ngừa</th><th>Ghi chú</th></tr>
</thead>
<tbody>
<tr><td>6-8 tuần</td><td>5 trong 1 (Mũi 1)</td><td>Carre, Viêm gan, Parvo, Parainfluenza, Lepto</td><td>Bắt buộc</td></tr>
<tr><td>10-12 tuần</td><td>5 trong 1 (Mũi 2)</td><td>Nhắc mũi 1</td><td>Cách mũi 1: 3-4 tuần</td></tr>
<tr><td>14-16 tuần</td><td>5 trong 1 (Mũi 3) + Dại</td><td>Hoàn thành cơ bản + Dại</td><td>Dại: từ 3 tháng tuổi</td></tr>
<tr><td>1 năm tuổi</td><td>5 trong 1 + Dại (Nhắc)</td><td>Duy trì miễn dịch</td><td>Nhắc hàng năm</td></tr>
<tr><td>Hàng năm</td><td>5 trong 1 + Dại</td><td>Bảo vệ suốt đời</td><td>Cách nhau 11-12 tháng</td></tr>
</tbody>
</table>

<h2>Lịch tiêm phòng cho MÈO</h2>
<table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse:collapse;">
<thead>
<tr><th>Tuổi</th><th>Vắc-xin</th><th>Bệnh phòng ngừa</th><th>Ghi chú</th></tr>
</thead>
<tbody>
<tr><td>8-9 tuần</td><td>3 trong 1 (Mũi 1)</td><td>Panleukopenia, Herpes, Calicivirus</td><td>Bắt buộc</td></tr>
<tr><td>12-13 tuần</td><td>3 trong 1 (Mũi 2)</td><td>Nhắc mũi 1</td><td>Cách mũi 1: 3-4 tuần</td></tr>
<tr><td>16-17 tuần</td><td>3 trong 1 (Mũi 3) + Dại</td><td>Hoàn thành cơ bản + Dại</td><td>Dại: từ 3 tháng tuổi</td></tr>
<tr><td>1 năm tuổi</td><td>3 trong 1 + Dại (Nhắc)</td><td>Duy trì miễn dịch</td><td>Nhắc hàng năm</td></tr>
<tr><td>Hàng năm</td><td>3 trong 1 + Dại</td><td>Bảo vệ suốt đời</td><td>Cách nhau 11-12 tháng</td></tr>
</tbody>
</table>

<h2>Lưu ý QUAN TRỌNG trước tiêm</h2>
<ul>
<li>Thú cưng khỏe mạnh, không sốt, không nôn, không tiêu chảy</li>
<li>Đã tẩy giun trước tiêm 1 tuần (chó con/mèo con)</li>
<li>Không tắm, không vận động mạnh 3 ngày sau tiêm</li>
<li>Theo dõi phản ứng 30 phút tại phòng khám sau tiêm</li>
<li>Mang sổ tiêm/giấy tờ cũ để bác sĩ theo dõi lịch sử</li>
</ul>

<h2>Phản ứng thường gặp sau tiêm (Bình thường)</h2>
<ul>
<li>Sốt nhẹ (<39.5°C), uể oải 24-48h</li>
<li>Sưng nhẹ, đau tại chỗ tiêm</li>
<li>Ăn kém, ngủ nhiều</li>
<li><strong>Cần đến phòng khám ngay nếu:</strong> Sốt cao >40°C, nôn nhiều, sưng mặt/mômes, khó thở, sốc phản vệ</li>
</ul>

<h2>Vắc-xin phổ biến tại Việt Nam</h2>
<ul>
<li><strong>Chó:</strong> Nobivac DHPPi/L, Versican Plus DHPPi/L, Canigen DHPPi/L, Rabisin (Dại)</li>
<li><strong>Mèo:</strong> Nobivac Tricat Trio, Purevax RCCh, Feligen CRP, Rabisin (Dại)</li>
</ul>

<p>Đặt lịch tiêm phòng chuẩn, an toàn, được bác sĩ theo dõi phản ứng tại <a href="https://phongkhamthucung.nauto.io.vn">Phòng khám Thú cưng</a>. Hệ thống tự động nhắc lịch tiêm nhắc qua Email miễn phí.</p>',
                'thumbnail' => 'posts/lich-tiem-phong-cho-meo.jpg',
                'meta_title' => 'Lịch tiêm phòng chó mèo chuẩn Việt Nam 2024 - Đầy đủ 5 bệnh, 3 bệnh, Dại',
                'meta_description' => 'Bảng lịch tiêm phòng chó mèo chi tiết theo độ tuổi: vắc-xin 5 bệnh, 3 bệnh, dại. Lưu ý trước/sau tiêm, vắc-xin phổ biến tại Việt Nam. Đặt lịch tiêm online, nhắc tự động qua Email.',
                'meta_keywords' => 'lịch tiêm phòng chó, lịch tiêm phòng mèo, vắc-xin 5 bệnh, vắc-xin 3 bệnh, tiêm dại chó mèo',
                'status' => 'published',
                'views_count' => 2100,
                'published_at' => Carbon::today()->subDays(1),
            ],
        ];

        foreach ($posts as $post) {
            Post::create($post);
        }
    }
}