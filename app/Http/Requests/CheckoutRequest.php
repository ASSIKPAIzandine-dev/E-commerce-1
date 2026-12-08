<?php

namespace App\Http\Requests;

use App\Models\Order;
use App\Support\AfricanCities;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:32'],
            'shipping_address' => ['required', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', Rule::in(AfricanCities::all())],
            'shipping_zip' => ['required', 'string', 'max:20'],
            'shipping_country' => ['required', 'string', Rule::in(AfricanCities::countries())],
            'payment_method' => ['required', Rule::in(array_keys(Order::PAYMENT_METHODS))],
            'notes' => ['nullable', 'string', 'max:1000'],
            'card_number' => ['nullable', 'string', 'max:32'],
            'card_expiry' => ['nullable', 'string', 'max:10'],
            'card_cvc' => ['nullable', 'string', 'max:6'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'customer_name.required' => 'Indiquez le nom du destinataire.',
            'customer_email.required' => 'Une adresse e-mail est nécessaire pour la confirmation.',
            'shipping_address.required' => 'L’adresse de livraison est obligatoire.',
            'shipping_city.required' => 'La ville est obligatoire.',
            'shipping_city.in' => 'Choisissez une ville de livraison dans la liste.',
            'shipping_zip.required' => 'Le code postal est obligatoire.',
            'shipping_country.in' => 'Choisissez un pays de livraison dans la liste.',
            'payment_method.required' => 'Choisissez un moyen de paiement.',
        ];
    }
}
