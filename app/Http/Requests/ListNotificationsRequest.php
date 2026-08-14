<?php

namespace App\Http\Requests;

use App\Enums\NotificationPriorityEnum;
use App\Enums\NotificationStatusEnum;
use App\Enums\UserNotificationStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ListNotificationsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['sometimes', Rule::enum(NotificationStatusEnum::class)],
            'priority' => ['sometimes', Rule::enum(NotificationPriorityEnum::class)],
            'user_id' => ['sometimes', 'integer', 'exists:users,id'],
            'recipient_status' => ['sometimes', Rule::enum(UserNotificationStatusEnum::class)],
            'idempotency_key' => ['sometimes', 'string', 'max:255'],
            'from' => ['sometimes', 'date'],
            'to' => ['sometimes', 'date', 'after_or_equal:from'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ];
    }
}
