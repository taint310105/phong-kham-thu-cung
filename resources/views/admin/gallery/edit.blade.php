@extends('layouts.admin')

@php use Illuminate\Support\Str; @endphp

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-semibold text-gray-900">Chỉnh sửa: {{ Str::limit($gallery->title, 50) }}</h1>
        <a href="{{ route('admin.gallery.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
            Quay lại
        </a>
    </div>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.gallery.update', $gallery) }}" enctype="multipart/form-data" class="max-w-2xl mx-auto">
    @csrf
    @method('PUT')

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Thông tin hình ảnh</h2>

        <div class="space-y-4">
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Tiêu đề / Thẻ Alt <span class="text-red-500">*</span></label>
                <input type="text" name="title" id="title" required value="{{ $gallery->title }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Loại hình ảnh <span class="text-red-500">*</span></label>
                <select name="type" id="type" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    <option value="banner" {{ $gallery->type === 'banner' ? 'selected' : '' }}>Banner (Trang chủ - Slider)</option>
                    <option value="gallery" {{ $gallery->type === 'gallery' ? 'selected' : '' }}>Thư viện ảnh (Trang thư viện)</option>
                </select>
                @error('type')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div id="link-url-field" class="{{ $gallery->type !== 'banner' ? 'hidden' : '' }}">
                <label for="link_url" class="block text-sm font-medium text-gray-700 mb-1">Liên kết khi bấm vào Banner</label>
                <input type="url" name="link_url" id="link_url" value="{{ $gallery->link_url }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                       placeholder="https://example.com/dat-lich">
                <p class="mt-1 text-sm text-gray-500">Chỉ áp dụng cho loại Banner. Để trống nếu không cần liên kết.</p>
            </div>

            <div>
                <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1">Thứ tự hiển thị</label>
                <input type="number" name="sort_order" id="sort_order" value="{{ $gallery->sort_order }}" min="0"
                       class="w-full max-w-xs px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                <p class="mt-1 text-sm text-gray-500">Số nhỏ hơn hiển thị trước. Mặc định: 0</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Trạng thái</label>
                <div class="flex items-center">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ $gallery->is_active ? 'checked' : '' }}
                           class="h-4 w-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500">
                    <label for="is_active" class="ml-2 text-sm text-gray-700">Hiển thị trên trang web</label>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <label class="block text-sm font-medium text-gray-700 mb-2">Ảnh</label>

        <div class="flex items-center space-x-4">
            <div id="image-preview" class="w-48 h-36 bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center border border-gray-200">
                <img src="{{ asset('storage/' . $gallery->image_path) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover">
            </div>
            <div>
                <input type="file" name="image_path" id="image_path" accept="image/*"
                       class="sr-only" onchange="previewImage(this)">
                <button type="button" onclick="document.getElementById('image_path').click()"
                        class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
                    Thay đổi ảnh
                </button>
                <button type="button" onclick="removeImage()"
                        class="ml-2 px-3 py-2 border border-red-300 text-red-600 rounded-lg hover:bg-red-50 text-sm font-medium transition-colors">
                    Xóa ảnh
                </button>
                <input type="hidden" name="remove_image" id="remove_image" value="0">
                <span class="text-sm text-gray-500">Tối đa 5MB. Định dạng: JPG, PNG, WebP</span>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center justify-end space-x-4">
        <a href="{{ route('admin.gallery.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
            Hủy
        </a>
        <button type="submit" class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            Cập nhật
        </button>
    </div>
</form>
@endsection

@push('scripts')
    <script>
        // Toggle link URL field based on type
        document.getElementById('type').addEventListener('change', function() {
            document.getElementById('link-url-field').classList.toggle('hidden', this.value !== 'banner');
        });

        // Image preview
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('image-preview').innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function removeImage() {
            document.getElementById('image-preview').innerHTML = `<svg class="h-10 w-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>`;
            document.getElementById('image_path').value = '';
            document.getElementById('remove_image').value = '1';
        }
    </script>
@endpush