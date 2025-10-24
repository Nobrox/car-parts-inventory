<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCarRequest extends FormRequest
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
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'registration_number' => [
                'nullable',
                'string',
                'max:7',
                Rule::requiredIf($this->input('is_registered') == true),
                'regex:/^[A-Z0-9\-]+$/i' // Simple registration number format validation
            ],
            'is_registered' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Názov auta je povinný.',
            'name.string' => 'Názov auta musí byť textový reťazec.',
            'name.max' => 'Názov auta nesmie presiahnuť 255 znakov.',
            'registration_number.required' => 'Evidenčné číslo je povinné pre registrované autá.',
            'registration_number.max' => 'Evidenčné číslo nemôže mať viac ako 7 characterov.',
            'registration_number.regex' => 'Evidenčné číslo má nesprávny formát.',
            'is_registered.boolean' => 'Pole registrácie musí byť pravda alebo nepravda.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('is_registered')) {
            $this->merge([
                'is_registered' => $this->boolean('is_registered'),
            ]);
        }
    }
}
