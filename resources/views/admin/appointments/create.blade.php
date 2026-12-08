@extends('layouts.admin')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-semibold text-gray-900">Tạo lịch hẹn tại quầy</h1>
        <a href="{{ route('admin.appointments.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
            Quay lại
        </a>
    </div>
@endsection

@php
    $inputClass = 'w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500';
    $petsMap = $customers->mapWithKeys(fn ($c) => [
        $c->id => $c->pets->map(fn ($p) => [
            'id' => $p->id,
            'label' => $p->name . ' — ' . $p->species . ($p->breed ? ' (' . $p->breed . ')' : ''),
        ])->values(),
    ]);
@endphp

@section('content')
<form method="POST" action="{{ route('admin.appointments.store') }}" class="max-w-3xl mx-auto">
    @csrf

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Customer & Pet --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Khách hàng &amp; thú cưng</h2>

        <input type="hidden" name="customer_mode" id="customer_mode" value="{{ old('customer_mode', 'existing') }}">
        <input type="hidden" name="pet_mode" id="pet_mode" value="{{ old('pet_mode', 'existing') }}">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="customer_id" class="block text-sm font-medium text-gray-700 mb-1">Khách hàng <span class="text-red-500">*</span></label>
                <select name="customer_id" id="customer_id" class="{{ $inputClass }}">
                    <option value="">Chọn khách hàng...</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}" {{ (string) old('customer_id') === (string) $customer->id ? 'selected' : '' }}>
                            {{ $customer->name }}{{ $customer->phone ? ' — ' . $customer->phone : '' }}
                        </option>
                    @endforeach
                    <option value="new" {{ old('customer_id') === 'new' ? 'selected' : '' }}>+ Tạo khách hàng mới</option>
                </select>
            </div>

            <div>
                <label for="pet_id" class="block text-sm font-medium text-gray-700 mb-1">Thú cưng <span class="text-red-500">*</span></label>
                <select name="pet_id" id="pet_id" class="{{ $inputClass }}">
                    <option value="">Chọn khách hàng trước...</option>
                </select>
            </div>
        </div>

        <div id="new-customer-fields" class="hidden mt-4">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="new_customer_name" class="block text-sm font-medium text-gray-700 mb-1">Họ tên khách hàng <span class="text-red-500">*</span></label>
                    <input type="text" name="new_customer_name" id="new_customer_name" value="{{ old('new_customer_name') }}" placeholder="Nguyễn Văn A" class="{{ $inputClass }}">
                </div>
                <div>
                    <label for="new_customer_phone" class="block text-sm font-medium text-gray-700 mb-1">Số điện thoại <span class="text-red-500">*</span></label>
                    <input type="text" name="new_customer_phone" id="new_customer_phone" value="{{ old('new_customer_phone') }}" placeholder="09xx xxx xxx" class="{{ $inputClass }}">
                </div>
                <div>
                    <label for="new_customer_email" class="block text-sm font-medium text-gray-700 mb-1">Email (không bắt buộc)</label>
                    <input type="email" name="new_customer_email" id="new_customer_email" value="{{ old('new_customer_email') }}" placeholder="khach@email.com" class="{{ $inputClass }}">
                </div>
            </div>
            <p class="mt-2 text-sm text-gray-500">Khách hàng mới sẽ cần tạo thú cưng mới bên dưới.</p>
        </div>

        <div id="new-pet-fields" class="hidden mt-4">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="new_pet_name" class="block text-sm font-medium text-gray-700 mb-1">Tên thú cưng <span class="text-red-500">*</span></label>
                    <input type="text" name="new_pet_name" id="new_pet_name" value="{{ old('new_pet_name') }}" placeholder="Bông" class="{{ $inputClass }}">
                </div>
                <div>
                    <label for="new_pet_species" class="block text-sm font-medium text-gray-700 mb-1">Loài <span class="text-red-500">*</span></label>
                    <input type="text" name="new_pet_species" id="new_pet_species" value="{{ old('new_pet_species') }}" placeholder="Chó / Mèo..." list="species-list" class="{{ $inputClass }}">
                    <datalist id="species-list">
                        <option value="Chó"></option>
                        <option value="Mèo"></option>
                        <option value="Thỏ"></option>
                        <option value="Chim cảnh"></option>
                        <option value="Hamster"></option>
                    </datalist>
                </div>
                <div>
                    <label for="new_pet_breed" class="block text-sm font-medium text-gray-700 mb-1">Giống</label>
                    <input type="text" name="new_pet_breed" id="new_pet_breed" value="{{ old('new_pet_breed') }}" placeholder="Poodle, Anh lông ngắn..." class="{{ $inputClass }}">
                </div>
                <div>
                    <label for="new_pet_age" class="block text-sm font-medium text-gray-700 mb-1">Độ tuổi</label>
                    <input type="text" name="new_pet_age" id="new_pet_age" value="{{ old('new_pet_age') }}" placeholder="2 tuổi" class="{{ $inputClass }}">
                </div>
                <div>
                    <label for="new_pet_weight" class="block text-sm font-medium text-gray-700 mb-1">Cân nặng (kg)</label>
                    <input type="number" name="new_pet_weight" id="new_pet_weight" value="{{ old('new_pet_weight') }}" step="0.1" min="0" placeholder="4.5" class="{{ $inputClass }}">
                </div>
                <div>
                    <label for="new_pet_gender" class="block text-sm font-medium text-gray-700 mb-1">Giới tính</label>
                    <select name="new_pet_gender" id="new_pet_gender" class="{{ $inputClass }}">
                        <option value="male" {{ old('new_pet_gender', 'male') === 'male' ? 'selected' : '' }}>Đực</option>
                        <option value="female" {{ old('new_pet_gender') === 'female' ? 'selected' : '' }}>Cái</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    {{-- Appointment --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Thông tin lịch hẹn</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="service_id" class="block text-sm font-medium text-gray-700 mb-1">Dịch vụ <span class="text-red-500">*</span></label>
                <select name="service_id" id="service_id" required class="{{ $inputClass }}">
                    <option value="">Chọn dịch vụ...</option>
                    @foreach ($services as $category => $categoryServices)
                        <optgroup label="{{ $category }}">
                            @foreach ($categoryServices as $service)
                                <option value="{{ $service->id }}"
                                        data-price="{{ number_format($service->price) }}"
                                        data-duration="{{ $service->duration_minutes }}"
                                        {{ (string) old('service_id') === (string) $service->id ? 'selected' : '' }}>
                                    {{ $service->name }} — {{ number_format($service->price) }}đ
                                </option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
                <p id="service-hint" class="mt-1 text-sm text-gray-500"></p>
            </div>

            <div>
                <label for="doctor_id" class="block text-sm font-medium text-gray-700 mb-1">Bác sĩ <span class="text-red-500">*</span></label>
                <select name="doctor_id" id="doctor_id" required class="{{ $inputClass }}">
                    <option value="">Chọn bác sĩ...</option>
                    @foreach ($doctors as $doctor)
                        <option value="{{ $doctor->id }}" {{ (string) old('doctor_id') === (string) $doctor->id ? 'selected' : '' }}>
                            {{ $doctor->name }}{{ $doctor->specialty ? ' — ' . $doctor->specialty : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="appointment_date" class="block text-sm font-medium text-gray-700 mb-1">Ngày hẹn <span class="text-red-500">*</span></label>
                <input type="date" name="appointment_date" id="appointment_date" required
                       min="{{ now()->format('Y-m-d') }}"
                       value="{{ old('appointment_date') }}"
                       class="{{ $inputClass }}">
            </div>

            <div>
                <label for="time_slot" class="block text-sm font-medium text-gray-700 mb-1">Khung giờ <span class="text-red-500">*</span></label>
                <select name="time_slot" id="time_slot" required disabled class="{{ $inputClass }}">
                    <option value="">Chọn dịch vụ, bác sĩ và ngày trước</option>
                </select>
                <p id="slots-msg" class="mt-1 text-sm text-gray-500"></p>
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Trạng thái</label>
                <select name="status" id="status" class="{{ $inputClass }}">
                    @foreach (['pending' => 'Chờ xác nhận', 'confirmed' => 'Đã xác nhận', 'in_progress' => 'Đang khám'] as $value => $label)
                        <option value="{{ $value }}" {{ old('status', 'confirmed') === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mt-4">
            <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Ghi chú</label>
            <textarea name="notes" id="notes" rows="3" placeholder="Triệu chứng, yêu cầu riêng của khách..." class="{{ $inputClass }}">{{ old('notes') }}</textarea>
        </div>
    </div>

    {{-- Payment at counter --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Thanh toán</h2>

        <label class="flex items-center gap-2 text-sm text-gray-700">
            <input type="checkbox" name="pay_now" id="pay_now" value="1" {{ old('pay_now') ? 'checked' : '' }} class="h-4 w-4 accent-emerald-600">
            Ghi nhận thanh toán ngay tại quầy
        </label>

        <div id="payment-fields" class="hidden mt-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-1">Phương thức <span class="text-red-500">*</span></label>
                    <select name="payment_method" id="payment_method" class="{{ $inputClass }}">
                        <option value="cash" {{ old('payment_method', 'cash') === 'cash' ? 'selected' : '' }}>Tiền mặt</option>
                        <option value="bank_transfer" {{ old('payment_method') === 'bank_transfer' ? 'selected' : '' }}>Chuyển khoản</option>
                    </select>
                </div>
                <div>
                    <label for="transaction_code" class="block text-sm font-medium text-gray-700 mb-1">Mã giao dịch (nếu có)</label>
                    <input type="text" name="transaction_code" id="transaction_code" value="{{ old('transaction_code') }}" placeholder="VD: GD123456" class="{{ $inputClass }}">
                </div>
            </div>
        </div>
    </div>

    <div class="flex items-center gap-3">
        <button type="submit" class="px-5 py-2.5 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
            Tạo lịch hẹn
        </button>
        <a href="{{ route('admin.appointments.index') }}" class="px-5 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
            Hủy
        </a>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const petsByCustomer = @json($petsMap);
    const timeSlotsUrl = @json(route('admin.appointments.timeSlots'));
    const oldPetId = @json(old('pet_id'));
    const oldTimeSlot = @json(old('time_slot', ''));

    const customerSelect = document.getElementById('customer_id');
    const petSelect = document.getElementById('pet_id');
    const customerModeInput = document.getElementById('customer_mode');
    const petModeInput = document.getElementById('pet_mode');
    const newCustomerFields = document.getElementById('new-customer-fields');
    const newPetFields = document.getElementById('new-pet-fields');
    const serviceSelect = document.getElementById('service_id');
    const serviceHint = document.getElementById('service-hint');
    const doctorSelect = document.getElementById('doctor_id');
    const dateInput = document.getElementById('appointment_date');
    const slotSelect = document.getElementById('time_slot');
    const slotsMsg = document.getElementById('slots-msg');
    const payNowCheckbox = document.getElementById('pay_now');
    const paymentFields = document.getElementById('payment-fields');

    function syncPet() {
        const isNewPet = petSelect.value === 'new';
        petModeInput.value = isNewPet ? 'new' : 'existing';
        newPetFields.classList.toggle('hidden', !isNewPet);
    }

    function syncCustomer() {
        const cid = customerSelect.value;
        const isNewCustomer = cid === 'new';
        customerModeInput.value = isNewCustomer ? 'new' : 'existing';
        newCustomerFields.classList.toggle('hidden', !isNewCustomer);

        petSelect.innerHTML = '';
        if (isNewCustomer) {
            petSelect.innerHTML = '<option value="new">+ Thú cưng mới</option>';
            petSelect.disabled = true;
            newPetFields.classList.remove('hidden');
            petModeInput.value = 'new';
            return;
        }

        petSelect.disabled = false;
        petSelect.innerHTML = '<option value="">Chọn thú cưng...</option>' +
            (petsByCustomer[cid] || []).map(p =>
                `<option value="${p.id}">${p.label}</option>`).join('') +
            '<option value="new">+ Thú cưng mới</option>';
        syncPet();
    }

    function updateServiceHint() {
        const opt = serviceSelect.options[serviceSelect.selectedIndex];
        serviceHint.textContent = opt && opt.dataset.price
            ? `Giá: ${opt.dataset.price}đ · Thời lượng: ${opt.dataset.duration} phút`
            : '';
    }

    async function loadSlots() {
        const doctorId = doctorSelect.value;
        const date = dateInput.value;
        const serviceId = serviceSelect.value;
        if (!doctorId || !date || !serviceId) return;

        slotSelect.disabled = true;
        slotSelect.innerHTML = '<option value="">Đang tải khung giờ...</option>';
        slotsMsg.textContent = '';

        try {
            const res = await fetch(`${timeSlotsUrl}?doctor_id=${doctorId}&date=${date}&service_id=${serviceId}`, {
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            slotSelect.innerHTML = '';

            if (!data.slots || data.slots.length === 0) {
                slotSelect.innerHTML = '<option value="">Không có khung giờ trống</option>';
                slotsMsg.textContent = data.message || 'Bác sĩ không làm việc vào ngày này.';
            } else {
                slotSelect.innerHTML = '<option value="">Chọn giờ hẹn</option>' +
                    data.slots.map(s =>
                        `<option value="${s.time}" ${s.available ? '' : 'disabled'}>${s.label}${s.available ? '' : ' (đã đặt)'}</option>`).join('');
                if (!data.slots.some(s => s.available)) {
                    slotsMsg.textContent = 'Tất cả khung giờ trong ngày đã được đặt.';
                }
            }
            slotSelect.disabled = false;
            if (oldTimeSlot) slotSelect.value = oldTimeSlot;
        } catch (e) {
            slotSelect.innerHTML = '<option value="">Lỗi tải khung giờ, vui lòng thử lại</option>';
            slotSelect.disabled = false;
        }
    }

    customerSelect.addEventListener('change', syncCustomer);
    petSelect.addEventListener('change', syncPet);
    serviceSelect.addEventListener('change', () => { updateServiceHint(); loadSlots(); });
    doctorSelect.addEventListener('change', loadSlots);
    dateInput.addEventListener('change', loadSlots);
    payNowCheckbox.addEventListener('change', () => {
        paymentFields.classList.toggle('hidden', !payNowCheckbox.checked);
    });

    // Init from old() values (validation-error reload)
    syncCustomer();
    if (customerSelect.value && customerSelect.value !== 'new' && oldPetId) {
        petSelect.value = String(oldPetId);
        syncPet();
    }
    paymentFields.classList.toggle('hidden', !payNowCheckbox.checked);
    updateServiceHint();
    if (doctorSelect.value && dateInput.value && serviceSelect.value) loadSlots();
</script>
@endpush
