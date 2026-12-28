<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSponsorshipRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'organization' => ['required', 'string', 'max:120'],
            'contact_name' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'regex:/^05\d{8}$/'],
            'event_date' => ['required', 'date', 'after_or_equal:today'],
            'days' => ['required', 'integer', 'min:1', 'max:7'],
            'per_day' => ['required', 'integer', 'min:10', 'max:5000'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'organization.*' => __('اكتبي اسم الجهة'),
            'contact_name.*' => __('اكتبي اسم المسؤول'),
            'phone.*' => __('رقم الجوال لازم يبدأ بـ 05 ويكون ١٠ أرقام'),
            'event_date.*' => __('اختاري تاريخ الفعالية'),
            'days.*' => __('عدد الأيام من ١ إلى ٧'),
            'per_day.*' => __('عدد الحبات باليوم ١٠ على الأقل'),
            'notes.*' => __('الملاحظات طويلة شوي'),
        ];
    }
}
