@extends('layouts.master')

@section('title', $seo['title'])
@section('meta_description', $seo['meta_description'])
@section('meta_keywords', $seo['meta_keywords'])
@section('og_image', asset('images/og-contact.jpg'))
@section('og_type', 'website')

@section('content')
{{-- Page Header --}}
<section class="bg-gradient-to-r from-emerald-600 to-teal-700 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl sm:text-5xl font-bold mb-4">Liên hệ & Đặt lịch</h1>
        <p class="text-xl text-emerald-100 max-w-2xl mx-auto">Chúng tôi luôn sẵn sàng hỗ trợ bạn và "bạn nhỏ" yêu quý</p>
    </div>
</section>

{{-- Contact Info & Form --}}
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12">
            {{-- Contact Info --}}
            <div>
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Thông tin liên hệ</h2>

                <div class="space-y-6">
                    <div class="flex items-start space-x-4 p-4 bg-white rounded-xl shadow-sm border border-gray-100">
                        <div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center shrink-0">
                            <svg class="h-6 w-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 0111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Địa chỉ</h3>
                            <p class="text-gray-600 mt-1">123 Đường ABC, Quận 1, TP.HCM</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4 p-4 bg-white rounded-xl shadow-sm border border-gray-100">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center shrink-0">
                            <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Điện thoại</h3>
                            <p class="text-gray-600 mt-1"><a href="tel:0281234567" class="hover:text-emerald-600">028 1234 567</a></p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4 p-4 bg-white rounded-xl shadow-sm border border-gray-100">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center shrink-0">
                            <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Email</h3>
                            <p class="text-gray-600 mt-1"><a href="mailto:info@phongkhamthucung.nauto.io.vn" class="hover:text-emerald-600">info@phongkhamthucung.nauto.io.vn</a></p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4 p-4 bg-white rounded-xl shadow-sm border border-gray-100">
                        <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center shrink-0">
                            <svg class="h-6 w-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Giờ làm việc</h3>
                            <p class="text-gray-600 mt-1">Thứ 2 - Thứ 7: 08:00 - 17:00<br>Chủ nhật: 08:00 - 12:00</p>
                        </div>
                    </div>
                </div>

                {{-- Map Placeholder --}}
                <div class="mt-8">
                    <h3 class="font-semibold text-gray-900 mb-3">Bản đồ</h3>
                    <div class="aspect-video bg-gray-200 rounded-xl flex items-center justify-center overflow-hidden">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.5!2d106.6!3d10.7!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTDCsDQyJzAwLjQiTiAxMDZcsDM2JzAwLjAiRQ!5e0!3m2!1svi!2s!4v1234567890"
                                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>

            {{-- Contact Form / Booking CTA --}}
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Đặt lịch khám nhanh</h2>
                <p class="text-gray-600 mb-6">Điền thông tin bên dưới, chúng tôi sẽ liên hệ xác nhận trong vòng 30 phút</p>

                @auth
                    <div class="space-y-4">
                        <a href="{{ route('booking.create') }}" class="block w-full px-6 py-4 bg-emerald-600 text-white font-semibold rounded-lg text-center hover:bg-emerald-700 transition-colors text-lg">
                            Đặt lịch ngay
                        </a>
                        <p class="text-center text-gray-500">Hoặc gọi hotline <a href="tel:0281234567" class="text-emerald-600 font-medium">028 1234 567</a> để được hỗ trợ trực tiếp</p>
                    </div>
                @else
                    <div class="space-y-4">
                        <a href="{{ route('login') }}" class="block w-full px-6 py-4 bg-emerald-600 text-white font-semibold rounded-lg text-center hover:bg-emerald-700 transition-colors text-lg">
                            Đăng nhập để đặt lịch
                        </a>
                        <p class="text-center text-gray-500">Chưa có tài khoản? <a href="{{ route('register') }}" class="text-emerald-600 font-medium">Đăng ký ngay</a></p>
                        <hr class="border-gray-200">
                        <p class="text-center text-gray-500">Hoặc gọi hotline <a href="tel:0281234567" class="text-emerald-600 font-medium">028 1234 567</a> để được hỗ trợ trực tiếp</p>
                    </div>
                @endauth

                {{-- Quick Info --}}
                <div class="mt-8 pt-6 border-t border-gray-100 grid grid-cols-2 gap-4 text-center">
                    <div class="p-4 bg-gray-50 rounded-xl">
                        <div class="text-2xl font-bold text-emerald-600">30'</div>
                        <div class="text-sm text-gray-600">Phút phản hồi</div>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-xl">
                        <div class="text-2xl font-bold text-emerald-600">24/7</div>
                        <div class="text-sm text-gray-600">Hỗ trợ online</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- FAQ --}}
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-gray-900 text-center mb-12">Câu hỏi thường gặp</h2>
        <div class="max-w-3xl mx-auto space-y-4">
            @php
                $faqs = [
                    ['Q: Làm thế nào để đặt lịch khám?', 'A: Bạn có thể đặt lịch online qua website, gọi hotline 028 1234 567, hoặc đến trực tiếp phòng khám.'],
                    ['Q: Cần mang gì khi 데려 thú cưng đi khám?', 'A: Mang sổ tiêm phòng (nếu có), lịch sử bệnh án cũ, và mẫu phân/nước tiểu nếu bác sĩ yêu cầu.'],
                    ['Q: Phòng khám có chấp nhận bảo hiểm thú cưng không?', 'A: Hiện tại chúng tôi chưa kết nối trực tiếp với bảo hiểm, nhưng cung cấp hóa đơn chi tiết để bạn hoàn trả.'],
                    ['Q: Có dịch vụ khám tại nhà không?', 'A: Hiện tại chúng tôi chỉ khám tại phòng khám. Dịch vụ khám tại nhà đang trong kế hoạch phát triển.'],
                    ['Q: Thú cưng sợ bác sĩ, có cách nào giúp đỡ không?', 'A: Đ mang đồ chơi/thức ăn yêu thích, đến sớm 10 phút để thú cưng quen không gian, và báo cho bác sĩ biết.'],
                ];
            @endphp
            @foreach($faqs as $faq)
                <details class="group bg-gray-50 rounded-xl p-4">
                    <summary class="flex items-center justify-between cursor-pointer font-medium text-gray-900 list-none">
                        {{ $faq[0] }}
                        <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </summary>
                    <div class="mt-3 text-gray-600 leading-relaxed">{{ $faq[1] }}</div>
                </details>
            @endforeach
        </div>
    </div>
</section>
@endsection