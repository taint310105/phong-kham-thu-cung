@extends('layouts.master')

@section('title', 'Chỉnh sửa: ' . $pet->name . ' - ' . config('app.name'))

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Chỉnh sửa: {{ $pet->name }}</h1>
            <p class="text-gray-600 mt-1">Cập nhật thông tin thú cưng</p>
        </div>

        <form method="POST" action="{{ route('customer.pets.update', $pet) }}" enctype="multipart/form-data" class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Tên thú cưng <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name" required value="{{ $pet->name }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="species" class="block text-sm font-medium text-gray-700 mb-1">Loài <span class="text-red-500">*</span></label>
                    <select name="species" id="species" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="Chó" {{ $pet->species === 'Chó' ? 'selected' : '' }}>Chó</option>
                        <option value="Mèo" {{ $pet->species === 'Mèo' ? 'selected' : '' }}>Mèo</option>
                        <option value="Chim" {{ $pet->species === 'Chim' ? 'selected' : '' }}>Chim</option>
                        <option value="Hamster" {{ $pet->species === 'Hamster' ? 'selected' : '' }}>Hamster</option>
                        <option value="Khác" {{ $pet->species === 'Khác' ? 'selected' : '' }}>Khác</option>
                    </select>
                    @error('species')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="breed" class="block text-sm font-medium text-gray-700 mb-1">Giống <span class="text-red-500">*</span></label>
                    <input type="text" name="breed" id="breed" required value="{{ $pet->breed }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    @error('breed')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="age" class="block text-sm font-medium text-gray-700 mb-1">Tuổi <span class="text-red-500">*</span></label>
                    <input type="text" name="age" id="age" required value="{{ $pet->age }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                           placeholder="Ví dụ: 24 tháng, 2 năm, 6 tháng...">
                    <p class="mt-1 text-sm text-gray-500">Ví dụ: "24 tháng", "2 năm", "6 tháng"</p>
                    @error('age')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="weight" class="block text-sm font-medium text-gray-700 mb-1">Cân nặng (kg) <span class="text-red-500">*</span></label>
                    <input type="number" name="weight" id="weight" required value="{{ $pet->weight }}" step="0.1" min="0" max="200"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    @error('weight')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Giới tính <span class="text-red-500">*</span></label>
                <div class="flex space-x-6">
                    <label class="flex items-center cursor-pointer">
                        <input type="radio" name="gender" value="male" {{ $pet->gender === 'male' ? 'checked' : '' }} required
                               class="h-4 w-4 text-emerald-600 border-gray-300 focus:ring-emerald-500">
                        <span class="ml-2 text-sm text-gray-700">Đực</span>
                    </label>
                    <label class="flex items-center cursor-pointer">
                        <input type="radio" name="gender" value="female" {{ $pet->gender === 'female' ? 'checked' : '' }}
                               class="h-4 w-4 text-emerald-600 border-gray-300 focus:ring-emerald-500">
                        <span class="ml-2 text-sm text-gray-700">Cái</span>
                    </label>
                </div>
                @error('gender')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="image" class="block text-sm font-medium text-gray-700 mb-2">Ảnh thú cưng</label>
                <div class="flex items-center space-x-4">
                    <div id="image-preview" class="w-32 h-32 bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center border border-gray-200">
                        @if($pet->image)
                            <img src="{{ asset('storage/' . $pet->image) }}" alt="{{ $pet->name }}" class="w-full h-full object-cover">
                        @else
                            <svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        @endif
                    </div>
                    <div>
                        <input type="file" name="image" id="image" accept="image/*"
                               class="sr-only" onchange="previewImage(this)">
                        <button type="button" onclick="document.getElementById('image').click()"
                                class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
                            {{ $pet->image ? 'Thay đổi ảnh' : 'Chọn ảnh' }}
                        </button>
                        @if($pet->image)
                            <button type="button" onclick="removeImage()"
                                    class="ml-2 px-3 py-2 border border-red-300 text-red-600 rounded-lg hover:bg-red-50 text-sm font-medium transition-colors">
                                Xóa ảnh
                            </button>
                            <input type="hidden" name="remove_image" id="remove_image" value="0">
                        @endif
                        <span class="text-sm text-gray-500">Tối đa 5MB. Định dạng: JPG, PNG, WebP</span>
                    </div>
                </div>
                @error('image')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Ghi chú (Dị ứng, tiền sử bệnh, thói quen...)</label>
                <textarea name="notes" id="notes" rows="4"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">{{ $pet->notes }}</textarea>
                @error('notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex space-x-4 pt-4 border-t border-gray-100">
                <a href="{{ route('customer.pets.index') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
                    Hủy
                </a>
                <button type="submit" class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Cập nhật
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
    <script>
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
            document.getElementById('image-preview').innerHTML = `<svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>`;
            document.getElementById('image').value = '';
            document.getElementById('remove_image').value = '1';
        }
    </script>
@endpush