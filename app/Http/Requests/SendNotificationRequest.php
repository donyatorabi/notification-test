<?php

namespace App\Http\Requests;

use App\Enums\NotificationStatusEnum;
use App\Models\Notification;
use Illuminate\Foundation\Http\FormRequest;

class SendNotificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'notification_id' => $this->route('id'),
        ]);
    }

    public function rules(): array
    {
        return [
            'notification_id' => [
                'required',
                'integer',
                'exists:notifications,id',
            ],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $notification = Notification::query()->find($this->integer('notification_id'));

            if ($notification?->status !== NotificationStatusEnum::DRAFT) {
                $validator->errors()->add(
                    'notification_id',
                    'Only draft notifications can be sent.',
                );
            }
        });
    }
}
