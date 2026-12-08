@extends('layouts.admin')

@php use Illuminate\Support\Str; @endphp

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-semibold text-gray-900">Chỉnh sửa bài viết: {{ Str::limit($post->title, 50) }}</h1>
        <div class="flex space-x-2">
            <a href="{{ route('posts.show', $post->slug) }}" target="_blank" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
                Xem trang web
            </a>
            <a href="{{ route('admin.posts.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
                Quay lại
            </a>
        </div>
    </div>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.posts.update', $post) }}" enctype="multipart/form-data" class="max-w-4xl mx-auto">
    @csrf
    @method('PUT')

    {{-- Row 1: Title & Slug --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Thông tin cơ bản</h2>

        <div class="space-y-4">
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Tiêu đề <span class="text-red-500">*</span></label>
                <input type="text" name="title" id="title" required value="{{ $post->title }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">Slug (Đường dẫn thân thiện)</label>
                <div class="flex items-center">
                    <span class="px-3 py-2 bg-gray-100 rounded-l-lg text-gray-500 text-sm">{{ request()->getHttpHost() }}/tin-tuc/</span>
                    <input type="text" name="slug" id="slug" value="{{ $post->slug }}"
                           class="flex-1 px-4 py-2 border border-gray-300 rounded-r-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                </div>
                <p class="mt-1 text-sm text-gray-500">Chỉ chứa chữ cái, số và dấu gạch ngang.</p>
                @error('slug')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    {{-- Row 2: Category, Author, Status --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Danh mục <span class="text-red-500">*</span></label>
            <select name="category" id="category" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                <option value="">Chọn danh mục</option>
                @foreach($categories as $category)
                    <option value="{{ $category }}" {{ $post->category === $category ? 'selected' : '' }}>{{ $category }}</option>
                @endforeach
                <option value="other" {{ !in_array($post->category, $categories->toArray()) ? 'selected' : '' }}>Khác (nhập mới)</option>
            </select>
            <div id="custom-category" class="{{ !in_array($post->category, $categories->toArray()) ? '' : 'hidden' }} mt-2">
                <input type="text" name="custom_category" value="{{ !in_array($post->category, $categories->toArray()) ? $post->category : '' }}" placeholder="Nhập danh mục mới"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            @error('category')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <label for="author_id" class="block text-sm font-medium text-gray-700 mb-1">Tác giả <span class="text-red-500">*</span></label>
            <select name="author_id" id="author_id" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                @foreach($authors as $author)
                    <option value="{{ $author->id }}" {{ $post->author_id === $author->id ? 'selected' : '' }}>
                        {{ $author->name }} ({{ $author->role }})
                    </option>
                @endforeach
            </select>
            @error('author_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Trạng thái <span class="text-red-500">*</span></label>
            <select name="status" id="status" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                <option value="draft" {{ $post->status === 'draft' ? 'selected' : '' }}>Nháp</option>
                <option value="published" {{ $post->status === 'published' ? 'selected' : '' }}>Xuất bản</option>
            </select>
            @error('status')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Row 3: Published Date --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <label for="published_at" class="block text-sm font-medium text-gray-700 mb-1">Ngày xuất bản</label>
        <input type="datetime-local" name="published_at" id="published_at"
               value="{{ $post->published_at?->format('Y-m-d\TH:i') }}"
               class="w-full max-w-xs px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
        <p class="mt-1 text-sm text-gray-500">Chỉ áp dụng khi trạng thái là "Xuất bản". Để trống sẽ dùng thời gian hiện tại.</p>
        @error('published_at')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Row 4: Thumbnail --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <label class="block text-sm font-medium text-gray-700 mb-1">Ảnh bìa (Thumbnail)</label>
        <div class="flex items-center space-x-4">
            <div id="thumbnail-preview" class="w-40 h-24 bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center border border-gray-200">
                @if($post->thumbnail)
                    <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                @else
                    <svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                @endif
            </div>
            <div>
                <input type="file" name="thumbnail" id="thumbnail" accept="image/*"
                       class="sr-only" onchange="previewThumbnail(this)">
                <button type="button" onclick="document.getElementById('thumbnail').click()"
                        class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
                    {{ $post->thumbnail ? 'Thay đổi ảnh' : 'Chọn ảnh' }}
                </button>
                @if($post->thumbnail)
                    <button type="button" onclick="removeThumbnail()"
                            class="ml-2 px-3 py-2 border border-red-300 text-red-600 rounded-lg hover:bg-red-50 text-sm font-medium transition-colors">
                        Xóa ảnh
                    </button>
                    <input type="hidden" name="remove_thumbnail" id="remove_thumbnail" value="0">
                @endif
                <span class="text-sm text-gray-500">Tối đa 5MB. Định dạng: JPG, PNG, WebP</span>
            </div>
        </div>
        @error('thumbnail')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Row 5: SEO Fields --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Tối ưu SEO</h2>

        <div class="space-y-4">
            <div>
                <label for="meta_title" class="block text-sm font-medium text-gray-700 mb-1">Meta Title</label>
                <input type="text" name="meta_title" id="meta_title" maxlength="60" value="{{ $post->meta_title }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                       placeholder="Tiêu đề SEO (tối đa 60 ký tự)">
                <p class="mt-1 text-sm text-gray-500">Để trống sẽ dùng tiêu đề bài viết</p>
            </div>

            <div>
                <label for="meta_description" class="block text-sm font-medium text-gray-700 mb-1">Meta Description</label>
                <textarea name="meta_description" id="meta_description" rows="3" maxlength="160"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                          placeholder="Mô tả SEO (tối đa 160 ký tự)">{{ $post->meta_description }}</textarea>
                <p class="mt-1 text-sm text-gray-500">Để trống sẽ dùng tóm tắt bài viết</p>
            </div>

            <div>
                <label for="meta_keywords" class="block text-sm font-medium text-gray-700 mb-1">Meta Keywords</label>
                <input type="text" name="meta_keywords" id="meta_keywords" value="{{ $post->meta_keywords }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                       placeholder="Từ khóa, cách nhau bằng dấu phẩy">
                <p class="mt-1 text-sm text-gray-500">Ví dụ: chăm sóc chó, dinh dưỡng mèo, tiêm phòng</p>
            </div>
        </div>
    </div>

    {{-- Row 6: Content with TinyMCE --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Nội dung bài viết <span class="text-red-500">*</span></h2>

        <div>
            <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-1">Tóm tắt (Excerpt)</label>
            <textarea name="excerpt" id="excerpt" rows="3"
                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">{{ $post->excerpt }}</textarea>
        </div>

        <div class="mt-4">
            <textarea name="content" id="content" required>{{ $post->content }}</textarea>
            @error('content')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Actions --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center justify-end space-x-4">
        <a href="{{ route('admin.posts.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
            Hủy
        </a>
        <button type="submit" class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            Cập nhật
        </button>
    </div>
</form>
@endsection

@push('head')
    <!-- TinyMCE -->
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: '#content',
            height: 500,
            language: 'vi',
            menubar: true,
            plugins: [
                'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                'insertdatetime', 'media', 'table', 'help', 'wordcount', 'emoticons'
            ],
            toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | outdent indent | numlist bullist | link image media | table charmap emoticons | removeformat | code preview fullscreen',
            images_upload_url: '{{ route("admin.posts.uploadImage") }}',
            images_upload_handler: function (blobInfo, success, failure) {
                const formData = new FormData();
                formData.append('image', blobInfo.blob(), blobInfo.filename());

                fetch('{{ route("admin.posts.uploadImage") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        success(result.url);
                    } else {
                        failure(result.message || 'Upload thất bại');
                    }
                })
                .catch(() => failure('Lỗi kết nối'));
            },
            content_style: 'body { font-family: Figtree, sans-serif; font-size: 14px; line-height: 1.6; }',
            relative_urls: false,
            remove_script_host: false,
            convert_urls: true,
        });

        // Auto-generate slug from title (only if not manually edited)
        let slugManuallyEdited = false;
        document.getElementById('title').addEventListener('input', function() {
            const slugField = document.getElementById('slug');
            if (!slugManuallyEdited) {
                slugField.value = this.value
                    .toLowerCase()
                    .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
                    .replace(/[đĐ]/g, 'd')
                    .replace(/[^a-z0-9\s-]/g, '')
                    .trim()
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-');
            }
        });

        document.getElementById('slug').addEventListener('input', function() {
            slugManuallyEdited = true;
        });

        // Toggle custom category field
        document.getElementById('category').addEventListener('change', function() {
            document.getElementById('custom-category').classList.toggle('hidden', this.value !== 'other');
        });

        // Thumbnail preview
        function previewThumbnail(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('thumbnail-preview').innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function removeThumbnail() {
            document.getElementById('thumbnail-preview').innerHTML = `<svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>`;
            document.getElementById('thumbnail').value = '';
            document.getElementById('remove_thumbnail').value = '1';
        }
    </script>
@endpush