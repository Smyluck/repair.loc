<?php

namespace App\Http\Requests;

use App\RequestStatus;
use App\UserRole;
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
            'status' => ['nullable', 'in:'.implode(',', RequestStatus::values())],
            'assignedTo' => ['nullable', 'exists:users,id,role,'.UserRole::Master->value],
        ];
    }
}
