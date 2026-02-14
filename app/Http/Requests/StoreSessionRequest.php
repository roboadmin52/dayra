<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => 'required|exists:customers,id',
            'room_id' => 'required|exists:rooms,id',
            'party_size' => 'required|integer|min:1',
            'booking_id' => 'nullable|exists:bookings,id',
        ];
    }

    public function messages(): array
    {
        return [
            'customer_id.required' => 'يرجى اختيار العميل.',
            'room_id.required' => 'يرجى اختيار الغرفة.',
            'party_size.required' => 'يرجى تحديد عدد الأفراد.',
            'party_size.min' => 'يجب أن يكون عدد الأفراد 1 على الأقل.',
        ];
    }
}
