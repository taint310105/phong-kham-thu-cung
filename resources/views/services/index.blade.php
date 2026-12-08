@endpush    </script>
        });
            }));
                }
                    }
                        this.activeTab = hash;
                    if (['exam', 'vaccine', 'spa'].includes(hash)) {
                    const hash = window.location.hash.slice(1);
                    // Check URL hash for initial tab
                init() {
                activeTab: 'exam',
            Alpine.data('serviceTabs', () => ({
        document.addEventListener('alpine:init', () => {
    <script>
@push('scripts')

</section>
    </div>
        </a>
            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            Liên hệ tư vấn
        <a href="{{ route('contact') }}" class="inline-flex items-center px-8 py-3 bg-white text-emerald-600 font-semibold rounded-lg hover:bg-emerald-50 transition-colors text-lg">
        <p class="text-emerald-100 text-lg mb-8 max-w-2xl mx-auto">Liên hệ với chúng tôi để được tư vấn dịch vụ chuyên biệt cho thú cưng của bạn</p>
        <h2 class="text-3xl sm:text-4xl font-bold mb-4">Chưa tìm thấy dịch vụ phù hợp?</h2>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
<section class="py-16 bg-emerald-600 text-white">
{{-- CTA --}}

</section>
    </div>
        @endforeach
            </div>
                @endif
                    </div>
                        <p class="text-gray-500">Chưa có dịch vụ nào trong danh mục này</p>
                        <svg class="h-16 w-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                    <div class="text-center py-12">
                @else
                    </div>
                        @endforeach
                        </article>
                            </div>
                                </div>
                                    </a>
                                        Đặt lịch
                                       class="flex-1 px-4 py-2 bg-emerald-600 text-white font-medium rounded-lg text-center hover:bg-emerald-700 transition-colors">
                                    <a href="{{ route('booking.create', ['service' => $service->id]) }}"
                                    </a>
                                        Chi tiết
                                       class="flex-1 px-4 py-2 border-2 border-emerald-600 text-emerald-600 font-medium rounded-lg text-center hover:bg-emerald-50 transition-colors">
                                    <a href="{{ route('services.show', $service->slug) }}"
                                <div class="flex gap-2">
                                </div>
                                    <span class="text-gray-500 text-sm">{{ $service->duration_minutes }} phút</span>
                                    <span class="text-2xl font-bold text-emerald-600">{{ number_format($service->price) }}đ</span>
                                <div class="flex items-center justify-between mb-4">
                                <p class="text-gray-600 mb-4 line-clamp-3">{{ $service->description }}</p>
                                <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $service->name }}</h3>
                            <div class="p-6">
                            @endif
                                </div>
                                    <svg class="h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <div class="w-full h-48 bg-gray-100 flex items-center justify-center">
                            @else
                                     class="w-full h-48 object-cover">
                                     alt="{{ $service->name }}"
                                <img src="{{ asset('storage/' . $service->image) }}"
                            @if($service->image)
                        <article class="service-card bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        @foreach($services[$key] as $service)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @if(isset($services[$key]))

                </h2>
                    {{ $category['label'] }}
                    </span>
                        @endif
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.52 0-1.029.212-1.39.563a6.195 6.195 0 00-.29 2.866L5 14.5M9.75 3.104c.52 0 1.029.212 1.39.563a6.195 6.195 0 01.29 2.866l-2.81 8.436M15 15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12.75V6.563c0-1.027.54-1.955 1.357-2.431a25.054 25.054 0 014.478 0A2.237 2.237 0 0110.5 4.5h.113M15 15l3-3m0 0l-3-3m3 3H9"/></svg>
                        @else
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010.986 9H7a2 2 0 00-2 2v4a2 2 0 002 2h4a2 2 0 002-2v-.5a1 1 0 011-1h.5a1 1 0 011 1v.5a2 2 0 002 2h4a2 2 0 002-2v-4a2 2 0 00-2-2h-3.5a1 1 0 01-.862-1.5l3.197-2.132a1 1 0 00-.338-1.342 1 1 0 00-1.342.338z"/></svg>
                        @elseif($category['icon'] === 'syringe')
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        @if($category['icon'] === 'stethoscope')
                    <span class="w-10 h-10 rounded-lg bg-{{ $category['color'] }}-100 text-{{ $category['color'] }}-600 flex items-center justify-center mr-3">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
            <div id="panel-{{ $key }}" role="tabpanel" aria-labelledby="tab-{{ $key }}" x-show="activeTab === '{{ $key }}'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform translate-y-2" x-transition:enter-end="opacity-100 transform translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 transform translate-y-0" x-transition:leave-end="opacity-0 transform -translate-y-2" class="{{ $key !== 'exam' ? 'hidden' : '' }}">
        @foreach(['exam' => ['label' => 'Khám bệnh', 'icon' => 'stethoscope', 'color' => 'blue'], 'vaccine' => ['label' => 'Tiêm phòng', 'icon' => 'syringe', 'color' => 'green'], 'spa' => ['label' => 'Spa & Chăm sóc', 'icon' => 'sparkles', 'color' => 'purple']] as $key => $category)
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<section class="py-12 bg-gray-50">
{{-- Services Content --}}

</section>
    </div>
        </div>
            @endforeach
                </button>
                    {{ $label }}
                    @click="activeTab = '{{ $key }}'">
                    class="category-tab px-6 py-2 rounded-full text-sm font-medium border-2 border-emerald-600 text-emerald-600 hover:bg-emerald-50 {{ $key === 'exam' ? 'active' : '' }}"
                    data-target="panel-{{ $key }}"
                    id="tab-{{ $key }}"
                    aria-controls="panel-{{ $key }}"
                    aria-selected="{{ $key === 'exam' ? 'true' : 'false' }}"
                    role="tab"
                <button
            @foreach(['exam' => 'Khám bệnh', 'vaccine' => 'Tiêm phòng', 'spa' => 'Spa & Chăm sóc'] as $key => $label)
        <div class="flex flex-wrap gap-2 justify-center" role="tablist" aria-label="Danh mục dịch vụ">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<section class="py-8 bg-white sticky top-16 z-40 border-b border-gray-100">
{{-- Category Tabs --}}

</section>
    </div>
        <p class="text-xl text-emerald-100 max-w-2xl mx-auto">Đa dạng dịch vụ chăm sóc sức khỏe và làm đẹp cho thú cưng, đáp ứng mọi nhu cầu</p>
        <h1 class="text-4xl sm:text-5xl font-bold mb-4">Dịch vụ của chúng tôi</h1>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
<section class="bg-gradient-to-r from-emerald-600 to-teal-700 text-white py-16">
{{-- Page Header --}}

@endpush
    </style>
        .service-card { transition: all 0.3s ease; }
        .service-card:hover { transform: translateY(-4px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); }
        .category-tab.active { background-color: #059669; color: white; }
        .category-tab { transition: all 0.2s ease; }
    <style>
@push('head')

@section('og_type', 'website')
@section('og_image', $seo['og_image'])
@section('meta_keywords', $seo['meta_keywords'])
@section('meta_description', $seo['meta_description'])
@section('title', $seo['title'])

@extends('layouts.master')
