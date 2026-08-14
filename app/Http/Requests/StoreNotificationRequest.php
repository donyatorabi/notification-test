<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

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
        ];
    }
}
