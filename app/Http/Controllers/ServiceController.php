<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\JsonResponse;

class ServiceController extends Controller
{
    public function index(): JsonResponse
    {
        $services = Service::orderByDesc('created_at')->get()->map(function ($service) {
            return [
                'id'          => $service->id,
                'name'        => $service->name,
                'description' => $service->description,
                'created_at'  => $service->created_at->format('Y-m-d H:i:s'),
                'images'      => collect($service->images ?? [])->map(
                    fn ($img) => '/storage/' . ltrim($img, '/')
                )->values()->all(),
            ];
        });

        return response()->json(['status' => 'success', 'data' => $services]);
    }
}
