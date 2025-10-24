<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePartRequest;
use App\Http\Requests\UpdatePartRequest;
use App\Http\Resources\PartResource;
use App\Http\Resources\PartCollection;
use App\Models\Part;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class PartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): PartCollection
    {
        $query = Part::query()
            ->with('car');

        if ($request->filled('search')) {
            $query->search($request->input('search'));
        }

        if ($request->filled('car_id')) {
            $query->byCar($request->input('car_id'));
        }

        $parts = $query->latest()->paginate($request->input('per_page', 15));

        return new PartCollection($parts);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePartRequest $request): JsonResponse
    {
        $part = Part::create($request->validated());
        $part->load('car');

        return response()->json([
            'message' => 'Diel bol úspešne vytvorený.',
            'data' => new PartResource($part)
        ], Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Part $part): PartResource
    {
        $part->load('car');

        return new PartResource($part);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePartRequest $request, Part $part): JsonResponse
    {
        $part->update($request->validated());
        $part->load('car');

        return response()->json([
            'message' => 'Diel bol úspešne aktualizovaný.',
            'data' => new PartResource($part)
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Part $part): JsonResponse
    {
        try {
            $part->delete();

            return response()->json([
                'message' => 'Diel bol úspešne vymazaný.'
            ], Response::HTTP_NO_CONTENT);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Diel sa nepodarilo vymazať.',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
