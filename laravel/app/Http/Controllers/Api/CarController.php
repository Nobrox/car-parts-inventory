<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCarRequest;
use App\Http\Requests\UpdateCarRequest;
use App\Http\Resources\CarResource;
use App\Http\Resources\CarCollection;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): CarCollection
    {
        $query = Car::query()
            ->withCount('parts');

        if ($request->filled('search')) {
            $query->search($request->input('search'));
        }

        if ($request->has('is_registered')) {
            $query->where('is_registered', $request->boolean('is_registered'));
        }

        $cars = $query->latest()->paginate($request->input('per_page', 15));

        return new CarCollection($cars);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCarRequest $request): JsonResponse
    {
        $car = Car::create($request->validated());

        return response()->json([
            'message' => 'Auto bolo úspešne vytvorené.',
            'data' => new CarResource($car)
        ], Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Car $car): CarResource
    {
        $car->loadCount('parts');
        $car->load('parts.car');

        return new CarResource($car);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCarRequest $request, Car $car): JsonResponse
    {
        $car->update($request->validated());

        return response()->json([
            'message' => 'Auto bolo úspešne aktualizované.',
            'data' => new CarResource($car)
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Car $car): JsonResponse
    {
        try {
            $car->delete();

            return response()->json([
                'message' => 'Auto bolo úspešne vymazané.'
            ], Response::HTTP_NO_CONTENT);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Auto sa nepodarilo vymazať.',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
