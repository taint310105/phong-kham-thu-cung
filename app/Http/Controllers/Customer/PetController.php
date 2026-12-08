<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PetController extends Controller
{
    /**
     * Display a listing of the customer's pets.
     */
    public function index()
    {
        $pets = Auth::user()->pets()->latest()->paginate(10);
        return view('customer.pets.index', compact('pets'));
    }

    /**
     * Show the form for creating a new pet.
     */
    public function create()
    {
        return view('customer.pets.create');
    }

    /**
     * Store a newly created pet.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'species' => ['required', Rule::in(['Chó', 'Mèo', 'Chim', 'Hamster', 'Khác'])],
            'breed' => ['required', 'string', 'max:100'],
            'age' => ['required', 'string', 'max:50'], // e.g., "24 tháng", "2 năm"
            'weight' => ['required', 'numeric', 'min:0', 'max:200'],
            'gender' => ['required', Rule::in(['male', 'female'])],
            'notes' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        $validated['user_id'] = Auth::id();

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('pets', 'public');
        }

        Pet::create($validated);

        return redirect()->route('customer.pets.index')
            ->with('success', 'Hồ sơ thú cưng đã được tạo thành công!');
    }

    /**
     * Display the specified pet.
     */
    public function show(Pet $pet)
    {
        $this->authorize('view', $pet);
        $pet->load('appointments.service', 'appointments.doctor', 'medicalRecords.doctor');
        return view('customer.pets.show', compact('pet'));
    }

    /**
     * Show the form for editing the specified pet.
     */
    public function edit(Pet $pet)
    {
        $this->authorize('update', $pet);
        return view('customer.pets.edit', compact('pet'));
    }

    /**
     * Update the specified pet.
     */
    public function update(Request $request, Pet $pet)
    {
        $this->authorize('update', $pet);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'species' => ['required', Rule::in(['Chó', 'Mèo', 'Chim', 'Hamster', 'Khác'])],
            'breed' => ['required', 'string', 'max:100'],
            'age' => ['required', 'string', 'max:50'],
            'weight' => ['required', 'numeric', 'min:0', 'max:200'],
            'gender' => ['required', Rule::in(['male', 'female'])],
            'notes' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        if ($request->hasFile('image')) {
            if ($pet->image) {
                \Storage::disk('public')->delete($pet->image);
            }
            $validated['image'] = $request->file('image')->store('pets', 'public');
        }

        $pet->update($validated);

        return redirect()->route('customer.pets.index')
            ->with('success', 'Hồ sơ thú cưng đã được cập nhật!');
    }

    /**
     * Remove the specified pet.
     */
    public function destroy(Pet $pet)
    {
        $this->authorize('delete', $pet);

        if ($pet->image) {
            \Storage::disk('public')->delete($pet->image);
        }

        $pet->delete();

        return redirect()->route('customer.pets.index')
            ->with('success', 'Hồ sơ thú cưng đã được xóa!');
    }
}