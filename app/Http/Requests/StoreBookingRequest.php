<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'event_id' => 'required|exists:events,id',
            'user_name' => 'required|string|max:255',
            'user_email' => 'required|email|max:255',
        ];
    }
    public function messages(): array
    {
        return [
            'event_id.exists' => 'The selected event does not exist.',
            'user_name.required' => 'The name is required.',
            'user_email.required' => 'The email is required.',
            'user_email.email' => 'The email must be a valid email address.',
        ];
    }
}
