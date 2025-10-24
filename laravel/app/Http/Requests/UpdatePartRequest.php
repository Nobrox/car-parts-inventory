<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePartRequest extends FormRequest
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
        $partId = $this->route('part');

        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'serialnumber' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('parts', 'serialnumber')->ignore($partId)
            ],
            'car_id' => ['sometimes', 'required', 'integer', 'exists:cars,id'],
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
            'name.required' => 'Názov dielu je povinný.',
            'name.string' => 'Názov dielu musí byť textový reťazec.',
            'name.max' => 'Názov dielu nesmie presiahnuť 255 znakov.',
            'serialnumber.required' => 'Sériové číslo je povinné.',
            'serialnumber.unique' => 'Sériové číslo už existuje.',
            'serialnumber.max' => 'Sériové číslo nesmie presiahnuť 255 znakov.',
            'car_id.required' => 'Auto musí byť vybrané.',
            'car_id.exists' => 'Vybrané auto neexistuje.',
            'car_id.integer' => 'ID auta musí byť číslo.',
        ];
    }
}
