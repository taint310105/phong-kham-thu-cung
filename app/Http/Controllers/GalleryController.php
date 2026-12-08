<?php

namespace App\Http\Controllers;

use App\Models\Gallery;

class GalleryController extends Controller
{
    /**
     * Display a listing of gallery images.
     */
    public function index()
    {
        $banners = Gallery::banners()->active()->ordered()->get();
        $galleryImages = Gallery::gallery()->active()->ordered()->paginate(12);

        $seo = [
            'title' => 'Thư viện hình ảnh - ' . config('app.name'),
            'meta_description' => 'Thư viện hình ảnh phòng khám, trang thiết bị, đội ngũ y tế và những khoảnh khắc chăm sóc thú cưng tại ' . config('app.name') . '.',
            'meta_keywords' => 'hình ảnh phòng khám thú cưng, thư viện ảnh thú y, cơ sở vật chất phòng khám',
            'og_image' => $banners->first()?->image_path ? asset('storage/' . $banners->first()->image_path) : asset('images/og-default.jpg'),
        ];

        return view('gallery.index', compact('banners', 'galleryImages', 'seo'));
    }
}