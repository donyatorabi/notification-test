<?php

namespace App\Http\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Symfony\Component\HttpFoundation\Response;

trait ApiResponseTrait
{
    /**
     * @param array<string, mixed> $extra
     */
    protected function success(
        ?JsonResource $data = null,
        string $message = '',
        int $status = Response::HTTP_OK,
        array $extra = [],
    ): JsonResponse {
        return response()->json(
            array_merge(
                [
                    'success' => true,
                    'message' => $message,
                    'data' => $data,
                ],
                $data !== null ? $this->extractMeta($data) : [],
                $extra,
            ),
            $status,
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function extractMeta(JsonResource $resource): array
    {
        /** @var array<string, mixed> $response */
        $response = $resource->toResponse(request())->getData(true);

        if (! is_array($response)) {
            return [];
        }

        return array_intersect_key($response, array_flip(['meta', 'links']));
    }

    protected function created(?JsonResource $data = null, string $message = 'Created successfully'): JsonResponse
    {
        return $this->success($data, $message, Response::HTTP_CREATED);
    }

    protected function noContent(): JsonResponse
    {
        return response()->json(null, Response::HTTP_NO_CONTENT);
    }

    protected function error(string $message, int $status = Response::HTTP_INTERNAL_SERVER_ERROR, mixed $errors = null): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ], $status);
    }

    protected function notFound(string $message = 'Resource not found'): JsonResponse
    {
        return $this->error($message, Response::HTTP_NOT_FOUND);
    }

    protected function unauthorized(string $message = 'Unauthorized'): JsonResponse
    {
        return $this->error($message, Response::HTTP_UNAUTHORIZED);
    }

    protected function forbidden(string $message = 'Forbidden'): JsonResponse
    {
        return $this->error($message, Response::HTTP_FORBIDDEN);
    }
}
