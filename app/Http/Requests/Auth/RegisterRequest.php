<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:32'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.unique' => 'Un compte existe déjà avec cette adresse e-mail.',
            'password.confirmed' => 'Les deux mots de passe ne correspondent pas.',
        ];
    }

    /**
     * Renvoie un client déjà inscrit vers la connexion plutôt que vers le formulaire d’inscription.
     */
    protected function failedValidation(Validator $validator): void
    {
        $email = $this->input('email');
        $email = is_string($email) ? strtolower(trim($email)) : $email;

        if (is_string($email) && $validator->errors()->has('email') && User::query()->whereRaw('lower(email) = ?', [$email])->exists()) {
            $message = 'Vous avez déjà un compte avec cette adresse e-mail. Connectez-vous pour continuer.';
            $loginUrl = route('login');

            $this->session()->flash('status', $message);
            $this->session()->flashInput(['email' => $email]);

            if ($this->expectsJson()) {
                throw new HttpResponseException(response()->json([
                    'success' => false,
                    'redirect' => $loginUrl,
                    'message' => $message,
                ]));
            }

            throw new HttpResponseException(redirect()->to($loginUrl));
        }

        parent::failedValidation($validator);
    }
}
