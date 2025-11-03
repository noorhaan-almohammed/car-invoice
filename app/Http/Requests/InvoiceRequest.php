<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InvoiceRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $invoiceId = $this->route('invoice')?->id ?? null;

        return [
            'invoice_number' => [
                'required',
                Rule::unique('invoices', 'invoice_number')->ignore($invoiceId),
            ],
            'car_id' => 'required|exists:cars,id',
            'invoice_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.part_id' => 'required|exists:parts,id',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.count'     => 'required|integer|min:1',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ];
    }

    public function messages()
    {
        return [
            'invoice_number.required' => 'رقم الفاتورة مطلوب.',
            'invoice_number.unique' => 'رقم الفاتورة مستخدم مسبقاً.',
            'car_id.required' => 'الرجاء اختيار السيارة.',
            'car_id.exists' => 'السيارة المحددة غير موجودة.',
            'invoice_date.required' => 'تاريخ الفاتورة مطلوب.',
            'invoice_date.date' => 'تاريخ الفاتورة غير صالح.',
            'items.required' => 'يجب إضافة بند واحد على الأقل.',
            'items.array' => 'البنود غير صالحة.',
            'items.min' => 'يجب إضافة بند واحد على الأقل.',
            'items.*.part_id.required' => 'الرجاء اختيار القطعة.',
            'items.*.part_id.exists' => 'القطعة المحددة غير موجودة.',
            'items.*.price.required' => 'الرجاء إدخال السعر.',
            'items.*.price.numeric' => 'السعر يجب أن يكون رقماً.',
            'items.*.price.min' => 'السعر يجب أن يكون صفر أو أكثر.',
            'items.*.count.required' => 'الرجاء إدخال عدد القطع.',
            'items.*.count.integer' => 'عدد القطع يجب أن يكون رقماً صحيحاً.',
            'items.*.count.min' => 'عدد القطع يجب أن يكون واحداً على الأقل.',
            'images.array' => 'الصور غير صالحة.',
            'images.*.image' => 'كل ملف يجب أن يكون صورة صالحة.',
            'images.*.mimes' => 'يُسمح فقط بالأنواع: jpeg, png, jpg, gif, webp.',
            'images.*.max' => 'يجب ألا يتجاوز حجم الصورة 2 ميجابايت.',
        ];
    }
}
