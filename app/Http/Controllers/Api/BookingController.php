<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\SafariPackage;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Concerns\PreventsSpam;

class BookingController extends Controller
{
    use PreventsSpam;
    /**
     * Create a new booking
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'safari_package_id' => ['required', 'integer', Rule::exists('safari_packages', 'id')->where('is_active', true)],
            'travel_date' => 'required|date_format:Y-m-d|after:today|before:'.now()->addYears(3)->toDateString(),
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

        $safari = SafariPackage::where('is_active', true)->findOrFail($request->safari_package_id);

        $user = $request->user();
        $key = $request->header('Idempotency-Key');
        if ($key !== null && !preg_match('/\A[A-Za-z0-9._:-]{1,128}\z/', $key)) {
            return response()->json(['success' => false, 'message' => 'Invalid Idempotency-Key'], 422);
        }

        $message = $request->input('message') === null ? null : trim(strip_tags($request->input('message')));
        $message = $message === '' ? null : $message;
        $attributes = [
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'safari_package_id' => $request->safari_package_id,
            'tour_name' => $safari->title,
            'travel_date' => Carbon::parse($request->travel_date)->toDateString(),
            'travelers' => (int) $request->travelers,
            'message' => $message,
            'status' => 'pending',
        ];

        // Older mobile clients do not send Idempotency-Key. Their identical
        // authenticated retries still resolve to one booking. New clients
        // can generate a fresh key for a deliberate separate inquiry.
        $identity = $key === null
            ? 'api-fallback:'.$user->id.':'.json_encode([$safari->id, $attributes['travel_date'], $attributes['travelers'], $attributes['message']], JSON_INVALID_UTF8_SUBSTITUTE)
            : 'api:'.$user->id.':'.$key;

        try {
            $booking = Booking::firstOrCreate(['submission_key' => hash('sha256', $identity)], array_merge($attributes, $this->requestMeta($request)));
        } catch (\Throwable $error) {
            Log::channel('bookings')->error('API booking save failed', ['exception' => get_class($error)]);
            return response()->json(['success' => false, 'message' => 'Could not save your booking. Please try again.'], 500);
        }

        if (!$booking->wasRecentlyCreated && (
            (int) $booking->safari_package_id !== $safari->id
            || $booking->travel_date?->toDateString() !== $attributes['travel_date']
            || (int) $booking->travelers !== $attributes['travelers']
            || $booking->message !== $attributes['message']
        )) {
            return response()->json(['success' => false, 'message' => 'Idempotency-Key was already used for a different booking.'], 409);
        }

        return response()->json([
            'success' => true,
            'message' => $booking->wasRecentlyCreated ? 'Booking created successfully' : 'Booking already received',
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
