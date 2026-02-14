<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|regex:/^01[0125][0-9]{8}$/',
            'email' => 'nullable|email',
            'room_id' => 'required|exists:rooms,id',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required',
            'end_time' => 'required|different:start_time',
            'party_size' => 'required|integer|min:1',
            'coupon_code' => 'nullable|string',
            'notes' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'يرجى إدخال الاسم.',
            'phone.required' => 'رقم الموبايل مطلوب.',
            'phone.regex' => 'يرجى إدخال رقم موبايل مصري صحيح.',
            'room_id.required' => 'يرجى اختيار الغرفة.',
            'date.required' => 'يرجى اختيار التاريخ.',
            'date.after_or_equal' => 'لا يمكن الحجز في تاريخ سابق.',
            'start_time.required' => 'يرجى اختيار وقت البداية.',
            'end_time.required' => 'يرجى اختيار وقت النهاية.',
            'party_size.required' => 'يرجى تحديد عدد الأفراد.',
            'party_size.min' => 'يجب أن يكون عدد الأفراد 1 على الأقل.',
        ];
    }
}
