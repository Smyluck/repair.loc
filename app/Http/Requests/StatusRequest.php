<?php

namespace App\Http\Requests;

use App\RequestStatus;
use App\UserRole;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StatusRequest extends FormRequest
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
            'status' => ['nullable', 'in:'.implode(',', RequestStatus::values())],
            'assignedTo' => ['nullable', 'exists:users,id,role,'.UserRole::Master->value],
        ];
    }

    public function messages(): array
    {
        return [
            'status.in' => 'Выбран недопустимый статус.',
            'assignedTo.exists' => 'Выбранный мастер не найден.',
        ];
    }
}
