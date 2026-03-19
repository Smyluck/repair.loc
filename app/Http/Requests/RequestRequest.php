<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RequestRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'clientName' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^\+7\(\d{3}\)\d{3}-\d{2}-\d{2}$/'],
            'address' => ['required', 'string'],
            'problemText' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'clientName.required' => 'Поле «Имя клиента» обязательно.',
            'clientName.max' => 'Имя клиента не должно превышать 255 символов.',
            'phone.required' => 'Поле «Телефон» обязательно.',
            'phone.regex' => 'Телефон должен быть в формате +7(XXX)XXX-XX-XX.',
            'address.required' => 'Поле «Адрес» обязательно.',
            'problemText.required' => 'Поле «Проблема» обязательно.',
        ];
    }
}
