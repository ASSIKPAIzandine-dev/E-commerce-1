<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'store_name' => ['required', 'string', 'max:120'],
            'store_tagline' => ['nullable', 'string', 'max:160'],
            'store_email' => ['required', 'email', 'max:255'],
            'store_phone' => ['nullable', 'string', 'max:32'],
            'store_address' => ['nullable', 'string', 'max:255'],
            'announcement' => ['nullable', 'string', 'max:255'],
            'shipping_fee' => ['required', 'numeric', 'min:0', 'max:99999'],
            'free_shipping_threshold' => ['required', 'numeric', 'min:0', 'max:99999'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'support_hours' => ['nullable', 'string', 'max:120'],
        ];
    }
}
