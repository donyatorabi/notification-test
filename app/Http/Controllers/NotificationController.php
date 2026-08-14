<?php

namespace App\Http\Controllers;

use App\DTOs\CreateNotificationDTO;
use App\DTOs\SendNotificationDTO;
use App\Http\Requests\SendNotificationRequest;
use App\Http\Requests\StoreNotificationRequest;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class NotificationController extends Controller
{
    public function __construct(private readonly NotificationService $notificationService) {}

    public function store(StoreNotificationRequest $request): JsonResponse
    {
        $this->notificationService->createNotification(
            CreateNotificationDTO::fromArray($request->validated())
        );

        return $this->success(message: 'Notification created successfully.', status: Response::HTTP_CREATED);
    }

    public function send(SendNotificationRequest $request): JsonResponse
    {
        $this->notificationService->sendNotification(
            SendNotificationDTO::fromArray($request->validated())
        );

        return $this->success(message: 'Notification sent successfully.');
    }
}
