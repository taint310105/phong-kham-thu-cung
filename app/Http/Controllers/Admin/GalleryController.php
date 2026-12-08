<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GalleryController extends Controller
{
    /**
     * Display a listing of gallery items.
     */
    public function index(Request $request)
    {
        $query = Gallery::query();

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by status
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $galleries = $query->ordered()->paginate(15)->withQueryString();

        return view('admin.gallery.index', compact('galleries'));
    }

    /**
     * Show the form for creating a new gallery item.
     */
    public function create()
    {
        return view('admin.gallery.create');
    }

    /**
     * Store a newly created gallery item.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'image_path' => ['required', 'image', 'max:5120'],
            'type' => ['required', Rule::in(['banner', 'gallery'])],
            'link_url' => ['nullable', 'url', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $validated['image_path'] = $request->file('image_path')->store('galleries', 'public');
        $validated['is_active'] = $request->boolean('is_active', true);

        Gallery::create($validated);

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Hình ảnh đã được thêm thành công!');
    }

    /**
     * Display the specified gallery item.
     */
    public function show(Gallery $gallery)
    {
        return view('admin.gallery.show', compact('gallery'));
    }

    /**
     * Show the form for editing the specified gallery item.
     */
    public function edit(Gallery $gallery)
    {
        return view('admin.gallery.edit', compact('gallery'));
    }

    /**
     * Update the specified gallery item.
     */
    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'image_path' => ['nullable', 'image', 'max:5120'],
            'type' => ['required', Rule::in(['banner', 'gallery'])],
            'link_url' => ['nullable', 'url', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        // Handle image upload
        if ($request->hasFile('image_path')) {
            // Delete old image
            if ($gallery->image_path) {
                \Storage::disk('public')->delete($gallery->image_path);
            }
            $validated['image_path'] = $request->file('image_path')->store('galleries', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active', true);

        $gallery->update($validated);

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Hình ảnh đã được cập nhật thành công!');
    }

    /**
     * Remove the specified gallery item.
     */
    public function destroy(Gallery $gallery)
    {
        // Delete image
        if ($gallery->image_path) {
            \Storage::disk('public')->delete($gallery->image_path);
        }

        $gallery->delete();

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Hình ảnh đã được xóa!');
    }

    /**
     * Toggle active status (AJAX).
     */
    public function toggleStatus(Gallery $gallery)
    {
        $gallery->update(['is_active' => !$gallery->is_active]);

        return response()->json([
            'success' => true,
            'is_active' => $gallery->is_active,
            'message' => $gallery->is_active ? 'Đã kích hoạt' : 'Đã vô hiệu hóa',
        ]);
    }

    /**
     * Reorder gallery items (AJAX).
     */
    public function reorder(Request $request)
    {
        $request->validate([
            'items' => ['required', 'array'],
            'items.*.id' => ['required', 'exists:galleries,id'],
            'items.*.sort_order' => ['required', 'integer', 'min:0'],
        ]);

        foreach ($request->items as $item) {
            Gallery::where('id', $item['id'])->update(['sort_order' => $item['sort_order']]);
        }

        return response()->json(['success' => true, 'message' => 'Đã cập nhật thứ tự hiển thị']);
    }
}