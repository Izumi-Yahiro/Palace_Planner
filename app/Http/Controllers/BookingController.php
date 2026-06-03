<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Palace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller;
use Carbon\Carbon;

class BookingController extends Controller
{

    // List all bookings (for admin) or user's bookings
    public function index()
    {
        $user = Auth::user();
        $bookings = $user->bookings()->with(['palace'])->get();
        return response()->json($bookings);
    }

    // Admin: List all bookings
    public function adminIndex()
    {
        // Check if user is admin
        $user = Auth::user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }
        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Forbidden. Admins only.'], 403);
        }
        
        $bookings = Booking::with(['palace', 'user'])->get();
        return response()->json($bookings);
    }

    // Show a single booking
    public function show($id)
    {
        $booking = Booking::with(['palace', 'user'])->findOrFail($id);
        return response()->json($booking);
    }

    // Create a new booking
    public function store(Request $request)
    {
        $validated = $request->validate([
            'palace_id' => 'required|exists:palaces,id',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'guest_count' => 'required|integer|min:1',
        ]);

        // Check if palace is available for the requested time
        $existingBooking = Booking::where('palace_id', $validated['palace_id'])
            ->where('date', $validated['date'])
            ->where(function ($query) use ($validated) {
                $query->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhere(function ($q) use ($validated) {
                        $q->where('start_time', '<=', $validated['start_time'])
                            ->where('end_time', '>=', $validated['end_time']);
                    });
            })
            ->first();

        if ($existingBooking) {
            return response()->json(['message' => 'Palace is already booked for this time slot'], 409);
        }

        // Calculate total amount
        $palace = Palace::find($validated['palace_id']);
        $startTime = Carbon::parse($validated['start_time']);
        $endTime = Carbon::parse($validated['end_time']);
        $hours = $endTime->diffInHours($startTime);
        $totalAmount = $palace->price_per_hour * $hours;

        $booking = Booking::create([
            'palace_id' => $validated['palace_id'],
            'user_id' => Auth::id(),
            'date' => $validated['date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'guest_count' => $validated['guest_count'],
            'total_amount' => $totalAmount,
            'status' => 'confirmed',
        ]);

        return response()->json($booking->load(['palace']), 201);
    }

    // Admin: Create a new booking
    public function adminStore(Request $request)
    {
        // Check if user is admin
        $user = Auth::user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }
        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Forbidden. Admins only.'], 403);
        }

        $validated = $request->validate([
            'palace_id' => 'required|exists:palaces,id',
            'user_id' => 'required|exists:users,id',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'guest_count' => 'required|integer|min:1',
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);

        // Check if palace is available for the requested time
        $existingBooking = Booking::where('palace_id', $validated['palace_id'])
            ->where('date', $validated['date'])
            ->where(function ($query) use ($validated) {
                $query->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhere(function ($q) use ($validated) {
                        $q->where('start_time', '<=', $validated['start_time'])
                            ->where('end_time', '>=', $validated['end_time']);
                    });
            })
            ->first();

        if ($existingBooking) {
            return response()->json(['message' => 'Palace is already booked for this time slot'], 409);
        }

        // Calculate total amount
        $palace = Palace::find($validated['palace_id']);
        $startTime = Carbon::parse($validated['start_time']);
        $endTime = Carbon::parse($validated['end_time']);
        $hours = $endTime->diffInHours($startTime);
        $totalAmount = $palace->price_per_hour * $hours;

        $booking = Booking::create([
            'palace_id' => $validated['palace_id'],
            'user_id' => $validated['user_id'],
            'date' => $validated['date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'guest_count' => $validated['guest_count'],
            'total_amount' => $totalAmount,
            'status' => $validated['status'],
        ]);

        return response()->json($booking->load(['palace', 'user']), 201);
    }

    // Update a booking
    public function update(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);
        
        // Only allow user to update their own booking
        if ($booking->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'date' => 'sometimes|required|date|after_or_equal:today',
            'start_time' => 'sometimes|required|date_format:H:i',
            'end_time' => 'sometimes|required|date_format:H:i|after:start_time',
            'status' => 'sometimes|required|in:pending,confirmed,cancelled',
        ]);

        // Check for conflicts if date/time is being updated
        if (isset($validated['date']) || isset($validated['start_time']) || isset($validated['end_time'])) {
            $date = $validated['date'] ?? $booking->date;
            $startTime = $validated['start_time'] ?? $booking->start_time;
            $endTime = $validated['end_time'] ?? $booking->end_time;

            $existingBooking = Booking::where('palace_id', $booking->palace_id)
                ->where('id', '!=', $booking->id)
                ->where('date', $date)
                ->where(function ($query) use ($startTime, $endTime) {
                    $query->whereBetween('start_time', [$startTime, $endTime])
                        ->orWhereBetween('end_time', [$startTime, $endTime])
                        ->orWhere(function ($q) use ($startTime, $endTime) {
                            $q->where('start_time', '<=', $startTime)
                                ->where('end_time', '>=', $endTime);
                        });
                })
                ->first();

            if ($existingBooking) {
                return response()->json(['message' => 'Palace is already booked for this time slot'], 409);
            }
        }

        $booking->update($validated);
        return response()->json($booking->load(['palace']));
    }

    // Admin: Update any booking
    public function adminUpdate(Request $request, $id)
    {
        // Check if user is admin
        $user = Auth::user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }
        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Forbidden. Admins only.'], 403);
        }
        
        $booking = Booking::findOrFail($id);

        $validated = $request->validate([
            'date' => 'sometimes|required|date|after_or_equal:today',
            'start_time' => 'sometimes|required|date_format:H:i',
            'end_time' => 'sometimes|required|date_format:H:i|after:start_time',
            'status' => 'sometimes|required|in:pending,confirmed,cancelled',
        ]);

        // Check for conflicts if date/time is being updated
        if (isset($validated['date']) || isset($validated['start_time']) || isset($validated['end_time'])) {
            $date = $validated['date'] ?? $booking->date;
            $startTime = $validated['start_time'] ?? $booking->start_time;
            $endTime = $validated['end_time'] ?? $booking->end_time;

            $existingBooking = Booking::where('palace_id', $booking->palace_id)
                ->where('id', '!=', $booking->id)
                ->where('date', $date)
                ->where(function ($query) use ($startTime, $endTime) {
                    $query->whereBetween('start_time', [$startTime, $endTime])
                        ->orWhereBetween('end_time', [$startTime, $endTime])
                        ->orWhere(function ($q) use ($startTime, $endTime) {
                            $q->where('start_time', '<=', $startTime)
                                ->where('end_time', '>=', $endTime);
                        });
                })
                ->first();

            if ($existingBooking) {
                return response()->json(['message' => 'Palace is already booked for this time slot'], 409);
            }
        }

        $booking->update($validated);
        return response()->json($booking->load(['palace', 'user']));
    }

    // Cancel/Delete a booking
    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        
        // Only allow user to cancel their own booking
        if ($booking->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $booking->delete();
        return response()->json(['message' => 'Booking cancelled successfully']);
    }

    // Admin: Delete any booking
    public function adminDestroy($id)
    {
        // Check if user is admin
        $user = Auth::user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }
        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Forbidden. Admins only.'], 403);
        }
        
        $booking = Booking::findOrFail($id);
        $booking->delete();
        return response()->json(['message' => 'Booking deleted successfully']);
    }

    // Get available time slots for a palace on a specific date
    public function getAvailableSlots(Request $request)
    {
        $validated = $request->validate([
            'palace_id' => 'required|exists:palaces,id',
            'date' => 'required|date|after_or_equal:today',
        ]);

        $bookedSlots = Booking::where('palace_id', $validated['palace_id'])
            ->where('date', $validated['date'])
            ->get(['start_time', 'end_time']);

        // Generate available time slots (example: 9 AM to 10 PM, 1-hour slots)
        $availableSlots = [];
        $startHour = 9;
        $endHour = 22;

        for ($hour = $startHour; $hour < $endHour; $hour++) {
            $slotStart = sprintf('%02d:00', $hour);
            $slotEnd = sprintf('%02d:00', $hour + 1);

            $isBooked = $bookedSlots->contains(function ($slot) use ($slotStart, $slotEnd) {
                return ($slot->start_time <= $slotStart && $slot->end_time > $slotStart) ||
                       ($slot->start_time < $slotEnd && $slot->end_time >= $slotEnd) ||
                       ($slot->start_time >= $slotStart && $slot->end_time <= $slotEnd);
            });

            if (!$isBooked) {
                $availableSlots[] = [
                    'start_time' => $slotStart,
                    'end_time' => $slotEnd,
                ];
            }
        }

        return response()->json($availableSlots);
    }
} 