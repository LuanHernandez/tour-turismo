<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use Illuminate\Http\JsonResponse;

class TripController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $trips = Trip::orderBy('id')
            ->get()
            ->map(fn (Trip $trip) => [
                'id' => $trip->id,
                'name' => $trip->name,
                'trip_rule' => $trip->trip_rule,
                'origin' => $trip->origin,
                'destination' => $trip->destination,
                'departure_at' => $trip->departure_at?->toIso8601String(),
                'arrival_at' => $trip->arrival_at?->toIso8601String(),
                'ticket_price' => $trip->ticket_price,
                'passenger_count' => $trip->passenger_count,
                'vehicle_id' => $trip->vehicle_id,
            ]);

        return response()->json([
            'data' => $trips,
        ]);
    }
}