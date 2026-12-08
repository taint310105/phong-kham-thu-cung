<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Post;
use App\Models\Service;
use App\Models\User;

class HomeController extends Controller
{
    /**
     * Display the homepage.
     */
    public function index()
    {
        // Active banners for hero slider
        $banners = Gallery::banners()->active()->ordered()->get();

        // Active gallery images
        $galleryImages = Gallery::gallery()->active()->ordered()->take(8)->get();

        // Featured services (active, grouped by category)
        $services = Service::active()
            ->orderBy('category')
            ->orderBy('name')
            ->get()
            ->groupBy('category');

        // Active doctors with schedules
        $doctors = User::where('role', 'doctor')
            ->with('doctorSchedules')
            ->get();

        // Latest published posts
        $latestPosts = Post::published()
            ->latest('published_at')
            ->take(3)
            ->get();

        // SEO for homepage
        $seo = [
            'title' => config('app.name') . ' - Khám bệnh, Tiêm phòng, Spa thú cưng uy tín TP.HCM',
            'meta_description' => 'Phòng khám thú cưng uy tín tại TP.HCM. Dịch vụ khám bệnh, tiêm phòng, spa chăm sóc lông chuyên nghiệp. Đội ngũ bác sĩ giàu kinh nghiệm. Đặt lịch online nhanh chóng.',
            'meta_keywords' => 'phòng khám thú cưng, khám bệnh thú cưng, tiêm phòng chó mèo, spa thú cưng, đặt lịch khám thú cưng, bác sĩ thú y TP.HCM',
            'og_image' => $banners->first()?->image_path ? asset('storage/' . $banners->first()->image_path) : asset('images/og-default.jpg'),
        ];

        return view('home', compact('banners', 'galleryImages', 'services', 'doctors', 'latestPosts', 'seo'));
    }

    /**
     * Display contact page.
     */
    public function contact()
    {
        $seo = [
            'title' => 'Liên hệ & Đặt lịch - ' . config('app.name'),
            'meta_description' => 'Liên hệ đặt lịch khám, tiêm phòng, spa cho thú cưng tại ' . config('app.name') . '. Hotline: 028 1234 567. Địa chỉ: 123 Đường ABC, Quận 1, TP.HCM.',
            'meta_keywords' => 'liên hệ phòng khám thú cưng, đặt lịch khám thú cưng, hotline phòng khám thú cưng',
        ];

        return view('contact', compact('seo'));
    }

    /**
     * Display sitemap.xml
     */
    public function sitemap()
    {
        $posts = Post::published()->get(['slug', 'updated_at']);
        $services = Service::active()->get(['slug', 'updated_at']);
        $doctors = User::where('role', 'doctor')->get(['id', 'updated_at']);

        $urls = [];

        // Static pages
        $urls[] = ['url' => route('home'), 'lastmod' => now(), 'changefreq' => 'daily', 'priority' => '1.0'];
        $urls[] = ['url' => route('services.index'), 'lastmod' => now(), 'changefreq' => 'weekly', 'priority' => '0.9'];
        $urls[] = ['url' => route('doctors.index'), 'lastmod' => now(), 'changefreq' => 'weekly', 'priority' => '0.8'];
        $urls[] = ['url' => route('posts.index'), 'lastmod' => now(), 'changefreq' => 'daily', 'priority' => '0.9'];
        $urls[] = ['url' => route('gallery.index'), 'lastmod' => now(), 'changefreq' => 'weekly', 'priority' => '0.7'];
        $urls[] = ['url' => route('contact'), 'lastmod' => now(), 'changefreq' => 'monthly', 'priority' => '0.5'];

        // Posts
        foreach ($posts as $post) {
            $urls[] = [
                'url' => route('posts.show', $post->slug),
                'lastmod' => $post->updated_at,
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
        }

        // Services
        foreach ($services as $service) {
            $urls[] = [
                'url' => route('services.show', $service->slug),
                'lastmod' => $service->updated_at,
                'changefreq' => 'monthly',
                'priority' => '0.7',
            ];
        }

        // Doctors
        foreach ($doctors as $doctor) {
            $urls[] = [
                'url' => route('doctors.show', $doctor->id),
                'lastmod' => $doctor->updated_at,
                'changefreq' => 'monthly',
                'priority' => '0.6',
            ];
        }

        return response()->view('sitemap', compact('urls'))
            ->header('Content-Type', 'application/xml');
    }

    /**
     * Display robots.txt
     */
    public function robots()
    {
        $content = "User-agent: *\n";
        $content .= "Allow: /\n\n";
        $content .= "Sitemap: " . route('sitemap') . "\n";
        $content .= "Host: " . config('app.url') . "\n";

        return response($content, 200)
            ->header('Content-Type', 'text/plain');
    }
}