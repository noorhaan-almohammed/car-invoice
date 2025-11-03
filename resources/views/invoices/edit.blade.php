@extends('layouts.app')

@section('title', 'تعديل الفاتورة')

@section('content')
    <div class="p-6 space-y-8">

        <!-- العنوان العلوي -->
        <div class="flex flex-col sm:flex-row justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">تعديل الفاتورة</h1>
                <p class="text-gray-500 mt-1">قم بتعديل بيانات الفاتورة وحفظ التغييرات</p>
            </div>

            <a href="{{ route('invoices.index') }}"
                class="mt-4 sm:mt-0 inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 rounded-md shadow hover:bg-gray-300 transition">
                <i class="fa-solid fa-arrow-left ml-2"></i> الرجوع للقائمة
            </a>
        </div>

        <!-- نموذج التعديل -->
        <div class="bg-white rounded-2xl shadow-md p-8 max-w-4xl mx-auto">
            <form method="POST" action="{{ route('invoices.update', $invoice) }}" class="space-y-6"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- رقم الفاتورة -->
                <div>
                    <label for="invoice_number" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fa-solid fa-hashtag ml-1 text-gray-400"></i> رقم الفاتورة
                    </label>
                    <input type="text" name="invoice_number" id="invoice_number"
                        value="{{ old('invoice_number', $invoice->invoice_number) }}"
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
                            <option value="{{ $car->id }}"
                                {{ old('car_id', $invoice->car_id) == $car->id ? 'selected' : '' }}>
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
                    <input type="date" name="invoice_date" id="invoice_date"
                        value="{{ old('invoice_date', $invoice->invoice_date) }}"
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
                        @php $oldItems = old('items', $invoice->items->toArray()); @endphp
                        @foreach ($oldItems as $index => $item)
                            <div class="item-row flex flex-col sm:flex-row gap-3 bg-gray-50 p-3 rounded-lg">
                                <select name="items[{{ $index }}][part_id]"
                                    class="flex-1 border border-gray-300 rounded-md py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                    <option value="">اختر القطعة</option>
                                    @foreach ($parts as $part)
                                        <option value="{{ $part->id }}"
                                            {{ ($item['part_id'] ?? ($item['part']['id'] ?? '')) == $part->id ? 'selected' : '' }}>
                                            {{ $part->part_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <input type="number" name="items[{{ $index }}][price]" placeholder="السعر"
                                    step="0.01" value="{{ $item['price'] ?? '' }}"
                                    class="w-full sm:w-40 border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                <input type="number" name="items[{{ $index }}][count]" placeholder="العدد"
                                    min="1" value="{{ $item['count'] ?? 1 }}"
                                    class="w-full sm:w-24 border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                <button type="button" onclick="removeItem(this)"
                                    class="inline-flex items-center justify-center px-3 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 transition">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- الصور -->
                <div class="border-t pt-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-3">صور الفاتورة</h2>

                    <!-- الصور القديمة -->
                    <div class="flex flex-wrap gap-3" id="existing-images">
                        @foreach ($invoice->images as $image)
                            <div
                                class="relative group w-24 h-24 rounded-lg overflow-hidden border border-gray-200 shadow-sm">
                                <img src="{{ asset('storage/' . $image->image_path) }}"
                                    class="w-full h-full object-cover cursor-pointer preview-img transition duration-200 group-hover:opacity-90">
                                <button type="button"
                                    class="absolute top-1 right-1 bg-red-600 text-white rounded-full w-6 h-6 flex items-center justify-center opacity-0 group-hover:opacity-100 transition"
                                    data-id="{{ $image->id }}">
                                    <i class="fa-solid fa-xmark text-xs"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>

                    <!-- رفع صور جديدة -->
                    <div class="flex flex-wrap gap-3 items-center mt-4">
                        <label for="images"
                            class="w-24 h-24 flex items-center justify-center bg-gray-100 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer hover:bg-gray-200 transition group">
                            <i class="fa-solid fa-plus text-gray-400 text-3xl group-hover:text-blue-600 transition"></i>
                        </label>
                        <input type="file" id="images" name="images[]" multiple accept="image/*" class="hidden" />
                        <div id="preview-container" class="flex flex-wrap gap-3"></div>
                    </div>

                    @error('images')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    @error('images.*')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end pt-6 border-t">
                    <button type="submit"
                        class="inline-flex items-center px-6 py-2 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-md shadow hover:opacity-90 transition">
                        <i class="fa-solid fa-check ml-2"></i> تحديث الفاتورة
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let itemIndex = {{ count($oldItems) }};

        function addItem() {
            const container = document.getElementById('items-container');
            const html = `
<div class="item-row flex flex-col sm:flex-row gap-3 bg-gray-50 p-3 rounded-lg">
    <select name="items[${itemIndex}][part_id]" class="flex-1 border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
        <option value="">اختر القطعة</option>
        @foreach ($parts as $part)
            <option value="{{ $part->id }}">{{ $part->part_name }}</option>
        @endforeach
    </select>
    <input type="number" name="items[${itemIndex}][price]" placeholder="السعر" step="0.01" class="w-full sm:w-40 border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
    <input type="number" name="items[${itemIndex}][count]" placeholder="العدد" min="1" value="1" class="w-full sm:w-24 border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
    <button type="button" onclick="removeItem(this)" class="inline-flex items-center justify-center px-3 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 transition">
        <i class="fa-solid fa-trash"></i>
    </button>
</div>`;
            container.insertAdjacentHTML('beforeend', html);
            itemIndex++;
        }

        function removeItem(button) {
            button.closest('.item-row').remove();
        }

        // رفع الصور الجديدة مع preview
        const imageInput = document.getElementById('images');
        const previewContainer = document.getElementById('preview-container');
        let selectedImages = [];

        imageInput.addEventListener('change', e => {
            const newFiles = Array.from(e.target.files);
            selectedImages = selectedImages.concat(newFiles);
            const dataTransfer = new DataTransfer();
            selectedImages.forEach(file => dataTransfer.items.add(file));
            imageInput.files = dataTransfer.files;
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
                <img src="${event.target.result}" alt="Preview" class="w-full h-full object-cover cursor-pointer preview-img transition duration-200 group-hover:opacity-90">
                <button type="button" class="absolute top-1 right-1 bg-red-600 text-white rounded-full w-6 h-6 flex items-center justify-center opacity-0 group-hover:opacity-100 transition" onclick="removeNewImage(${index})">
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
            `;
                    previewContainer.appendChild(div);
                };
                reader.readAsDataURL(file);
            });
        }

        function removeNewImage(index) {
            selectedImages.splice(index, 1);
            const dataTransfer = new DataTransfer();
            selectedImages.forEach(file => dataTransfer.items.add(file));
            imageInput.files = dataTransfer.files;
            renderPreviews();
        }

        // حذف الصور القديمة عن طريق AJAX
        document.querySelectorAll('#existing-images button').forEach(btn => {
            btn.addEventListener('click', async function() {
                const imageId = this.dataset.id;
                if (!confirm('هل تريد حذف هذه الصورة؟')) return;
                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const response = await fetch(`/invoice-images/${imageId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json'
                    }
                });
                const result = await response.json();
                if (result.success) {
                    this.closest('.relative').remove();
                } else {
                    alert('حدث خطأ أثناء حذف الصورة.');
                }
            });
        });

        // تكبير الصورة عند النقر عليها
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('preview-img')) {
                const src = e.target.getAttribute('src');
                const overlay = document.createElement('div');
                overlay.className = "fixed inset-0 bg-black bg-opacity-80 flex items-center justify-center z-50";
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
