<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'delivery_date' => ['required', 'date', 'after_or_equal:'.now()->addDays((int) setting('notice_days', '2'))->toDateString(), 'before_or_equal:'.now()->addMonths(3)->toDateString()],
            'name' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'regex:/^05\d{8}$/'],
            'district' => ['required', 'string', 'max:80'],
            'address' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'json'],
            'save_address' => ['nullable', 'boolean'],
            'receipt' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,heic,pdf', 'max:4096'],
        ];
    }

    public function messages(): array
    {
        return [
            'delivery_date.before_or_equal' => __('نستقبل الطلبات لمدة ٣ شهور قدام بحد أقصى'),
            'delivery_date.*' => __('اختر تاريخ بعد :n أيام على الأقل', ['n' => setting('notice_days', '2')]),
            'name.*' => __('اكتبي الاسم'),
            'phone.*' => __('رقم الجوال لازم يبدأ بـ 05 ويكون ١٠ أرقام'),
            'district.*' => __('اكتبي الحي'),
            'address.*' => __('اكتبي العنوان أو رابط الموقع'),
            'notes.*' => __('الملاحظات طويلة شوي'),
            'items.*' => __('في مشكلة بالبوكس، حدّثي الصفحة وجربي مرة ثانية'),
            'receipt.*' => __('ارفعي إيصال التحويل (صورة أو PDF، أقل من ٤ ميجا)'),
        ];
    }

    public function cart(): array
    {
        return json_decode($this->input('items'), true) ?: [];
    }
}
