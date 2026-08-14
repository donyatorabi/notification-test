<?php

namespace App\Http\Controllers;

use App\DTOs\CreateNotificationDTO;
use App\DTOs\SendNotificationDTO;
use App\Http\Requests\ListNotificationsRequest;
use App\Http\Requests\SendNotificationRequest;
use App\Http\Requests\StoreNotificationRequest;
use App\Http\Resources\NotificationResource;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class NotificationController extends Controller
{
    public function __construct(private readonly NotificationService $notificationService) {}

    public function index(ListNotificationsRequest $request): JsonResponse
    {
        $notifications = $this->notificationService->listNotifications(
            $request->validated()
        );

        return $this->success(
            NotificationResource::collection($notifications),
        );
    }

    public function show(int $id): JsonResponse
    {
        return $this->success(
            new NotificationResource(
                $this->notificationService->getNotification($id)
            ),
        );
    }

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
