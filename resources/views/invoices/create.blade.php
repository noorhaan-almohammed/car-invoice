@extends('layouts.app')

@section('title', 'إضافة فاتورة جديدة')

@section('content')
    <div class="p-6 space-y-8">

        <!-- العنوان العلوي -->
        <div class="flex flex-col sm:flex-row justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">إضافة فاتورة جديدة</h1>
                <p class="text-gray-500 mt-1">قم بإدخال تفاصيل الفاتورة والمواد المرتبطة بها</p>
            </div>

            <a href="{{ route('invoices.index') }}"
                class="mt-4 sm:mt-0 inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 rounded-md shadow hover:bg-gray-300 transition">
                <i class="fa-solid fa-arrow-left ml-2"></i> الرجوع للقائمة
            </a>
        </div>

        <!-- نموذج الإضافة -->
        <div class="bg-white rounded-2xl shadow-md p-8 max-w-3xl mx-auto">
            <form action="{{ route('invoices.store') }}" method="POST" class="space-y-6" enctype="multipart/form-data">
                @csrf

                <!-- رقم الفاتورة -->
                <div>
                    <label for="invoice_number" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fa-solid fa-hashtag ml-1 text-gray-400"></i> رقم الفاتورة
                    </label>
                    <input type="text" name="invoice_number" id="invoice_number" value="{{ old('invoice_number') }}"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        required>
                    @error('invoice_number')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- السيارة -->
                <div>
                    <label for="car_id" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fa-solid fa-car ml-1 text-gray-400"></i> السيارة
                    </label>
                    <select name="car_id" id="car_id"
                        class="w-full border border-gray-300 rounded-md py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="">اختر السيارة</option>
                        @foreach ($cars as $car)
                            <option value="{{ $car->id }}" {{ old('car_id') == $car->id ? 'selected' : '' }}>
                                {{ $car->plate_number }}
                            </option>
                        @endforeach
                    </select>
                    @error('car_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- تاريخ الفاتورة -->
                <div>
                    <label for="invoice_date" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fa-solid fa-calendar-days ml-1 text-gray-400"></i> تاريخ الفاتورة
                    </label>
                    <input type="date" name="invoice_date" id="invoice_date" value="{{ old('invoice_date') }}"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    @error('invoice_date')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- المواد / القطع -->
                <div class="border-t pt-6">
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="text-xl font-bold text-gray-800">المواد / القطع</h2>
                        <button type="button" onclick="addItem()"
                            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm rounded-md shadow hover:opacity-90 transition">
                            <i class="fa-solid fa-plus ml-2"></i> إضافة قطعة
                        </button>
                    </div>

                    <div id="items-container" class="space-y-3">
                        <div class="item-row flex flex-col sm:flex-row gap-3 bg-gray-50 p-3 rounded-lg">
                            <select name="items[0][part_id]"
                                class="flex-1 border border-gray-300 rounded-md py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                <option value="">اختر القطعة</option>
                                @foreach ($parts as $part)
                                    <option value="{{ $part->id }}">{{ $part->part_name }}</option>
                                @endforeach
                            </select>

                            <input type="number" name="items[0][price]" placeholder="السعر" step="0.01"
                                class="w-full sm:w-32 border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">

                            <input type="number" name="items[0][count]" placeholder="العدد" min="1" value="1"
                                class="w-full sm:w-24 border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <input type="text" name="items[0][subtotal]" placeholder="الإجمالي" readonly
                                class="w-full sm:w-32 border border-gray-200 bg-gray-100 rounded-md px-3 py-2 text-gray-600">

                            <button type="button" onclick="removeItem(this)"
                                class="inline-flex items-center justify-center px-3 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 transition">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>

                    </div>
                </div>
                <!-- رفع الصور -->
                <div class="border-t pt-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-3">صور الفاتورة</h2>

                    <div class="space-y-3">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fa-solid fa-image ml-1 text-gray-400"></i> أضف صور الفاتورة (اختياري)
                        </label>

                        <!-- زر الرفع الأنيق -->
                        <div class="flex flex-wrap gap-3 items-center">
                            <label for="images"
                                class="w-24 h-24 flex items-center justify-center bg-gray-100 border-2 border-dashed border-gray-300 rounded-lg
                       cursor-pointer hover:bg-gray-200 transition group">
                                <i class="fa-solid fa-plus text-gray-400 text-3xl group-hover:text-blue-600 transition"></i>
                            </label>
                            <input type="file" id="images" name="images[]" multiple accept="image/*" class="hidden" />

                            <!-- معاينة الصور -->
                            <div id="preview-container" class="flex flex-wrap gap-3"></div>
                        </div>

                        @error('images')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        @error('images.*')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- زر الحفظ -->
                <div class="flex justify-end pt-6 border-t">
                    <button type="submit"
                        class="inline-flex items-center px-6 py-2 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-md shadow hover:opacity-90 transition">
                        <i class="fa-solid fa-check ml-2"></i> حفظ الفاتورة
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let itemIndex = 1;

        function addItem() {
            const container = document.getElementById('items-container');
            const html = `<div class="item-row flex flex-col sm:flex-row gap-3 bg-gray-50 p-3 rounded-lg">
                            <select name="items[${itemIndex}][part_id]"
                                class="flex-1 border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                <option value="">اختر القطعة</option>
                                @foreach ($parts as $part)
                                    <option value="{{ $part->id }}">{{ $part->part_name }}</option>
                                @endforeach
                            </select>

                            <input type="number" name="items[${itemIndex}][price]" placeholder="السعر" step="1000"
                                class="w-full sm:w-32 border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">

                            <input type="number" name="items[${itemIndex}][count]" placeholder="العدد" min="1" value="1"
                                class="w-full sm:w-24 border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">

                            <input type="text" name="items[${itemIndex}][subtotal]" placeholder="الإجمالي" readonly
                                class="w-full sm:w-32 border border-gray-200 bg-gray-100 rounded-md px-3 py-2 text-gray-600">

                            <button type="button" onclick="removeItem(this)"
                                class="inline-flex items-center justify-center px-3 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 transition">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>`;
            container.insertAdjacentHTML('beforeend', html);
            itemIndex++;
        }

        function removeItem(button) {
            button.closest('.item-row').remove();
            // لو حبيت، يمكنك إعادة حساب إجمالي الفاتورة هنا إذا أضفت عرض الإجمالي العام
        }

        // مستمع واحد للتحديثات — event delegation
        document.addEventListener('input', function(e) {
            // نتأكد أن التغيير في input للسعر أو العدد داخل صف عنصر
            const target = e.target;
            if (!target) return;

            const name = target.getAttribute('name') || '';

            if (name.includes('[price]') || name.includes('[count]')) {
                const row = target.closest('.item-row');
                if (!row) return;

                const priceInput = row.querySelector('input[name*="[price]"]');
                const countInput = row.querySelector('input[name*="[count]"]');
                const subtotalInput = row.querySelector('input[name*="[subtotal]"]');

                const price = parseFloat(priceInput?.value) || 0;
                const count = parseInt(countInput?.value) || 0;

                if (subtotalInput) {
                    subtotalInput.value = (price * count).toFixed(2);
                }
            }
        });

        // optional: update subtotal for initial row(s) on load (in case old values exist)
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.item-row').forEach(row => {
                const priceInput = row.querySelector('input[name*="[price]"]');
                const countInput = row.querySelector('input[name*="[count]"]');
                const subtotalInput = row.querySelector('input[name*="[subtotal]"]');
                if (priceInput && countInput && subtotalInput) {
                    const price = parseFloat(priceInput.value) || 0;
                    const count = parseInt(countInput.value) || 0;
                    subtotalInput.value = (price * count).toFixed(2);
                }
            });
        });
    </script>
    <script>
        const imageInput = document.getElementById('images');
        const previewContainer = document.getElementById('preview-container');
        let selectedImages = [];

        imageInput.addEventListener('change', (e) => {
            const newFiles = Array.from(e.target.files);

            // أضف الصور الجديدة إلى القائمة القديمة
            selectedImages = selectedImages.concat(newFiles);

            // إنشاء DataTransfer لتحديث حقل الإدخال
            const dataTransfer = new DataTransfer();
            selectedImages.forEach(file => dataTransfer.items.add(file));
            imageInput.files = dataTransfer.files;

            // إعادة رسم المعاينة
            renderPreviews();
        });

        function renderPreviews() {
            previewContainer.innerHTML = '';
            selectedImages.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const div = document.createElement('div');
                    div.className =
                        "relative group w-24 h-24 rounded-lg overflow-hidden border border-gray-200 shadow-sm";

                    div.innerHTML = `
                    <img src="${event.target.result}"
                         alt="Preview"
                         class="w-full h-full object-cover cursor-pointer preview-img transition duration-200 group-hover:opacity-90"
                         data-index="${index}">
                    <button type="button"
                        class="absolute top-1 right-1 bg-red-600 text-white rounded-full w-6 h-6 flex items-center justify-center opacity-0 group-hover:opacity-100 transition"
                        onclick="removeImage(${index})">
                        <i class="fa-solid fa-xmark text-xs"></i>
                    </button>
                `;
                    previewContainer.appendChild(div);
                };
                reader.readAsDataURL(file);
            });
        }

        function removeImage(index) {
            selectedImages.splice(index, 1);

            const dataTransfer = new DataTransfer();
            selectedImages.forEach(file => dataTransfer.items.add(file));
            imageInput.files = dataTransfer.files;

            renderPreviews();
        }

        // عرض الصورة في نافذة مكبرة
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('preview-img')) {
                const src = e.target.getAttribute('src');
                const overlay = document.createElement('div');
                overlay.className =
                    "fixed inset-0 bg-black bg-opacity-80 flex items-center justify-center z-50";
                overlay.innerHTML = `
                <img src="${src}" class="max-h-[80vh] max-w-[90vw] rounded-lg shadow-lg">
                <button class="absolute top-4 right-6 text-white text-3xl font-bold hover:opacity-80" id="closePreview">&times;</button>
            `;
                document.body.appendChild(overlay);
                document.getElementById('closePreview').onclick = () => overlay.remove();
            }
        });
    </script>


@endsection
