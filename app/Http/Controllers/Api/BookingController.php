<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\SafariPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookingController extends Controller
{
    /**
     * Create a new booking
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'safari_package_id' => 'required|exists:safari_packages,id',
            'travel_date' => 'required|date|after:today',
            'travelers' => 'required|integer|min:1|max:50',
            'message' => 'nullable|string|max:2000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $safari = SafariPackage::findOrFail($request->safari_package_id);

        $user = $request->user();
        $key = $request->header('Idempotency-Key');
        if ($key !== null && !preg_match('/\A[A-Za-z0-9._:-]{1,128}\z/', $key)) {
            return response()->json(['success' => false, 'message' => 'Invalid Idempotency-Key'], 422);
        }

        $attributes = [
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'safari_package_id' => $request->safari_package_id,
            'tour_name' => $safari->title,
            'travel_date' => $request->travel_date,
            'travelers' => $request->travelers,
            'message' => $request->message,
            'status' => 'pending',
        ];

        $booking = $key === null
            ? Booking::create($attributes)
            : Booking::firstOrCreate(['submission_key' => hash('sha256', 'api:' . $user->id . ':' . $key)], $attributes);

        return response()->json([
            'success' => true,
            'message' => 'Booking created successfully',
            'data' => $booking
        ], $booking->wasRecentlyCreated ? 201 : 200);
    }

    /**
     * Get user's bookings
     */
    public function index(Request $request)
    {
        $bookings = $request->user()->bookings()
            ->with('safariPackage')
            ->latest()
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $bookings->items(),
            'pagination' => [
                'total' => $bookings->total(),
                'per_page' => $bookings->perPage(),
                'current_page' => $bookings->currentPage(),
                'last_page' => $bookings->lastPage(),
            ]
        ]);
    }

    /**
     * Get single booking
     */
    public function show(Request $request, $id)
    {
        $booking = $request->user()->bookings()
            ->with('safariPackage')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $booking
        ]);
    }
}
