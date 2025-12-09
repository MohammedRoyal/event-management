<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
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
            'event_title' => 'required|string|max:255',
            'event_description' => 'required|string',
            'event_date' => 'required',
            'event_location' => 'required|string|max:255',
            'event_seat' => 'required|integer|min:5',
            'event_image' => 'required|image|max:5120|mimes:png,jpg',
        ];
    }
    public function messages(): array
    {
        return [
            'event_title.required' => 'The event title is required.',
            'event_description.required' => 'The event description is required.',
            'event_date.required' => 'The event date is required.',
            'event_location.required' => 'The event location is required.',
            'event_seat.required' => 'The number of seats is required.',
            'event_seat.integer' => 'The number of seats must be an integer.',
            'event_seat.min' => 'The number of seats must be at least 5.',
            'event_image.required' => 'The event image is required.',
            'event_image.image' => 'The event image must be an image file.',
            'event_image.max' => 'The event image must not exceed 5MB.',
            'event_image.mimes' => 'The event image must be a file of type: png, jpg.',
        ];
    }
}
