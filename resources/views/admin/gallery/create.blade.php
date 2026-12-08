@extends('layouts.admin')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-semibold text-gray-900">Thêm hình ảnh mới</h1>
        <a href="{{ route('admin.gallery.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
            Quay lại
        </a>
    </div>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data" class="max-w-2xl mx-auto">
    @csrf

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Thông tin hình ảnh</h2>

        <div class="space-y-4">
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Tiêu đề / Thẻ Alt <span class="text-red-500">*</span></label>
                <input type="text" name="title" id="title" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                       placeholder="Nhập tiêu đề mô tả hình ảnh">
                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Loại hình ảnh <span class="text-red-500">*</span></label>
                <select name="type" id="type" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    <option value="">Chọn loại</option>
                    <option value="banner">Banner (Trang chủ - Slider)</option>
                    <option value="gallery">Thư viện ảnh (Trang thư viện)</option>
                </select>
                @error('type')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div id="link-url-field" class="hidden">
                <label for="link_url" class="block text-sm font-medium text-gray-700 mb-1">Liên kết khi bấm vào Banner</label>
                <input type="url" name="link_url" id="link_url"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                       placeholder="https://example.com/dat-lich">
                <p class="mt-1 text-sm text-gray-500">Chỉ áp dụng cho loại Banner. Để trống nếu không cần liên kết.</p>
            </div>

            <div>
                <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1">Thứ tự hiển thị</label>
                <input type="number" name="sort_order" id="sort_order" value="0" min="0"
                       class="w-full max-w-xs px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                <p class="mt-1 text-sm text-gray-500">Số nhỏ hơn hiển thị trước. Mặc định: 0</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Trạng thái</label>
                <div class="flex items-center">
                    <input type="checkbox" name="is_active" id="is_active" value="1" checked
                           class="h-4 w-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500">
                    <label for="is_active" class="ml-2 text-sm text-gray-700">Hiển thị trên trang web</label>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <label class="block text-sm font-medium text-gray-700 mb-2">Ảnh <span class="text-red-500">*</span></label>

        <div class="flex items-center space-x-4">
            <div id="image-preview" class="w-48 h-36 bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center border border-gray-200">
                <svg class="h-10 w-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <div>
                <input type="file" name="image_path" id="image_path" accept="image/*" required
                       class="sr-only" onchange="previewImage(this)">
                <button type="button" onclick="document.getElementById('image_path').click()"
                        class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
                    Chọn ảnh
                </button>
                <span class="text-sm text-gray-500">Tối đa 5MB. Định dạng: JPG, PNG, WebP</span>
            </div>
        </div>
        @error('image_path')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center justify-end space-x-4">
        <a href="{{ route('admin.gallery.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
            Hủy
        </a>
        <button type="submit" class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Lưu hình ảnh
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
    </script>
@endpush