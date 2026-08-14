<?php

namespace App\Http\Requests;

use App\Enums\NotificationPriorityEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreNotificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],

            'preferred_type' => [
                'required',
                'integer',
                'exists:channels,id',
                'exists:providers,channel_id',
            ],

            'content' => [
                'required',
                'string',
            ],

            'priority' => [
                'sometimes',
                Rule::enum(NotificationPriorityEnum::class),
            ],

            'idempotency_key' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
            ],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->input('idempotency_key') === '') {
            $this->merge(['idempotency_key' => null]);
        }
    }
}
