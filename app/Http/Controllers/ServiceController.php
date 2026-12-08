<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Gallery;

class ServiceController extends Controller
{
    /**
     * Display a listing of services.
     */
    public function index()
    {
        $services = Service::active()
            ->orderBy('category')
            ->orderBy('name')
            ->get()
            ->groupBy('category');

        $seo = [
            'title' => 'Dịch vụ - ' . config('app.name'),
            'meta_description' => 'Danh sách dịch vụ khám bệnh, tiêm phòng, spa chăm sóc thú cưng tại ' . config('app.name') . '. Xem chi tiết giá cả, thời gian và đặt lịch online.',
            'meta_keywords' => 'dịch vụ phòng khám thú cưng, khám bệnh thú cưng, tiêm phòng chó mèo, spa thú cưng, giá dịch vụ thú y',
            'og_image' => asset('images/og-services.jpg'),
        ];

        return view('services.index', compact('services', 'seo'));
    }

    /**
     * Display the specified service.
     */
    public function show(Service $service)
    {
        if (!$service->is_active) {
            abort(404);
        }

        $relatedServices = Service::active()
            ->where('category', $service->category)
            ->where('id', '!=', $service->id)
            ->take(3)
            ->get();

        $seo = [
            'title' => $service->name . ' - ' . config('app.name'),
            'meta_description' => $service->description ?? 'Dịch vụ ' . $service->name . ' tại ' . config('app.name') . '. Giá: ' . number_format($service->price) . 'đ. Thời gian: ' . $service->duration_minutes . ' phút.',
            'meta_keywords' => $service->name . ', ' . $service->category . ', dịch vụ thú y, đặt lịch khám',
            'og_image' => $service->image ? asset('storage/' . $service->image) : asset('images/og-default.jpg'),
            'og_type' => 'article',
        ];

        return view('services.show', compact('service', 'relatedServices', 'seo'));
    }
}