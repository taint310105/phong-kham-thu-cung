<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nhắc lịch tiêm phòng</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f3f4f6;">
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="max-width: 600px; margin: 0 auto; padding: 40px 20px;">
        <tr>
            <td style="background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
                {{-- Header --}}
                <tr>
                    <td style="background: linear-gradient(135deg, #059669 0%, #047857 100%); padding: 32px; text-align: center;">
                        <div style="background-color: rgba(255,255,255,0.2); width: 80px; height: 80px; border-radius: 50%; margin: 0 auto 16px; display: flex; align-items: center; justify-content: center;">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" style="margin: auto;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h1 style="color: #ffffff; margin: 0; font-size: 28px; font-weight: 700;">{{ $clinic_name }}</h1>
                        <p style="color: rgba(255,255,255,0.9); margin: 8px 0 0; font-size: 16px;">Nhắc lịch tiêm phòng thú cưng</p>
                    </td>
                </tr>

                {{-- Content --}}
                <tr>
                    <td style="padding: 32px;">
                        <p style="font-size: 16px; color: #374151; line-height: 1.6; margin: 0 0 16px;">Kính gửi <strong>{{ $customer_name }}</strong>,</p>

                        <p style="font-size: 16px; color: #374151; line-height: 1.6; margin: 0 0 24px;">
                            Chúng tôi viết thư này để nhắc nhở bạn về lịch tiêm phòng sắp tới cho <strong>{{ $pet_name }}</strong> ({{ $pet_species }} - {{ $pet_breed }}).
                        </p>

                        {{-- Appointment Card --}}
                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border-radius: 12px; border: 1px solid #bbf7d0;">
                            <tr>
                                <td style="padding: 24px;">
                                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                        <tr>
                                            <td style="padding: 8px 0; border-bottom: 1px solid #bbf7d0;">
                                                <span style="font-size: 14px; color: #166534; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Lịch tiêm phòng</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 16px 0 8px;">
                                                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                                    <tr>
                                                        <td style="width: 40px; vertical-align: top;">
                                                            <div style="background-color: #059669; width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                                </svg>
                                                            </div>
                                                        </td>
                                                        <td style="padding-left: 12px;">
                                                            <p style="margin: 0; font-size: 14px; color: #166534; font-weight: 600;">{{ $vaccine_date }}</p>
                                                            <p style="margin: 4px 0 0; font-size: 13px; color: #15803d;">{{ $days_until > 0 ? "Còn {$days_until} ngày nữa" : ($days_until < 0 ? "Đã quá hạn " . abs($days_until) . " ngày" : "Hôm nay") }}</p>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 8px 0 0;">
                                                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                                    <tr>
                                                        <td style="padding: 8px 0;">
                                                            <span style="font-size: 13px; color: #166534;">Thú cưng:</span>
                                                            <span style="font-size: 13px; color: #166534; font-weight: 600; margin-left: 8px;">{{ $pet_name }} ({{ $pet_species }} - {{ $pet_breed }})</span>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="padding: 8px 0;">
                                                            <span style="font-size: 13px; color: #166534;">Dịch vụ:</span>
                                                            <span style="font-size: 13px; color: #166534; font-weight: 600; margin-left: 8px;">{{ $service_name }}</span>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="padding: 8px 0;">
                                                            <span style="font-size: 13px; color: #166534;">Bác sĩ:</span>
                                                            <span style="font-size: 13px; color: #166534; font-weight: 600; margin-left: 8px;">BS. {{ $doctor_name }} ({{ $doctor_specialty }})</span>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                {{-- Action Button --}}
                <tr>
                    <td style="padding: 32px 0 16px; text-align: center;">
                        <a href="{{ $booking_url }}" style="display: inline-block; background: linear-gradient(135deg, #059669 0%, #047857 100%); color: #ffffff; padding: 16px 32px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 16px; box-shadow: 0 4px 14px rgba(5, 150, 105, 0.4);">
                            Đặt lịch / Xem chi tiết
                        </a>
                    </td>
                </tr>

                {{-- Important Notes --}}
                <tr>
                    <td style="padding: 0 0 16px;">
                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background-color: #fef3c7; border-radius: 8px; border: 1px solid #fde68a;">
                            <tr>
                                <td style="padding: 16px;">
                                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                        <tr>
                                            <td style="width: 24px; vertical-align: top;">
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 16h.01"/>
                                                </svg>
                                            </td>
                                            <td style="padding-left: 12px;">
                                                <p style="margin: 0 0 8px; font-size: 13px; color: #92400e; font-weight: 600;">Lưu ý quan trọng:</p>
                                                <ul style="margin: 0; padding-left: 20px; font-size: 13px; color: #92400e; line-height: 1.8;">
                                                    <li>Đến trước giờ hẹn <strong>15-20 phút</strong> để thủ tục đăng ký</li>
                                                    <li>Mang theo <strong>sổ tiêm phòng</strong> (nếu có) và lịch sử bệnh án cũ</li>
                                                    <li>Không cho thú cưng ăn trước tiêm <strong>2-3 giờ</strong> (nếu cần gây tê)</li>
                                                    <li>Theo dõi thú cưng <strong>30 phút</strong> sau tiêm tại phòng khám</li>
                                                    <li>Liên hệ ngay nếu thấy phản ứng: sốt cao, nôn, sưng mặt, khó thở</li>
                                                </ul>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                {{-- Clinic Info --}}
                <tr>
                    <td style="padding: 24px 0 0; border-top: 1px solid #e5e7eb;">
                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                            <tr>
                                <td style="padding: 12px 0; font-size: 13px; color: #6b7280;">
                                    <strong>{{ $clinic_name }}</strong><br>
                                    📍 {{ $clinic_address }}<br>
                                    📞 {{ $clinic_phone }}<br>
                                    🌐 {{ $booking_url }}
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 16px 0 0; font-size: 12px; color: #9ca3af; text-align: center;">
                                    Email này được gửi tự động từ hệ thống quản lý {{ $clinic_name }}.<br>
                                    Vui lòng không trả lời email này. Nếu cần hỗ trợ, hãy gọi hotline hoặc đặt lịch trực tuyến.
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>