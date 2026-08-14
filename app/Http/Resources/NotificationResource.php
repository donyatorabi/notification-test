<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'content' => $this->content,
            'status' => $this->status?->value,
            'priority' => $this->priority?->value,
            'idempotency_key' => $this->idempotency_key,
            'recipients_count' => $this->whenCounted('userNotifications'),
            'recipients' => UserNotificationResource::collection($this->whenLoaded('userNotifications')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
