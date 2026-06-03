<?php

namespace App\Http\Controllers;

use App\Models\Palace;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PalaceController extends Controller
{


    // List all palaces
    public function index()
    {
        return response()->json(Palace::with(['menu.menuItems'])->get());
    }

    // Show a single palace
    public function show($id)
    {
        $palace = Palace::with(['menu.menuItems'])->findOrFail($id);
        return response()->json($palace);
    }

    // Create a new palace
    public function store(Request $request)
    {
        // Check if user is admin
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            return response()->json(['message' => 'Forbidden. Admins only.'], 403);
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'capacity' => 'required|integer',
            'description' => 'nullable|string',
            'price_per_hour' => 'required|numeric',
        ]);
        $palace = Palace::create($validated);
        return response()->json($palace, 201);
    }

    // Update a palace
    public function update(Request $request, $id)
    {
        // Check if user is admin
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            return response()->json(['message' => 'Forbidden. Admins only.'], 403);
        }
        
        $palace = Palace::findOrFail($id);
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'location' => 'sometimes|required|string|max:255',
            'capacity' => 'sometimes|required|integer',
            'description' => 'nullable|string',
            'price_per_hour' => 'sometimes|required|numeric',
        ]);
        $palace->update($validated);
        return response()->json($palace);
    }

    // Delete a palace
    public function destroy($id)
    {
        // Check if user is admin
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            return response()->json(['message' => 'Forbidden. Admins only.'], 403);
        }
        
        $palace = Palace::findOrFail($id);
        $palace->delete();
        return response()->json(['message' => 'Palace deleted successfully']);
    }

    // Get palace calendar/availability for a date range
    public function getCalendar(Request $request, $id)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'view' => 'sometimes|in:month,week,day',
        ]);

        $palace = Palace::findOrFail($id);
        $view = $request->get('view', 'month');
        
        $bookings = $palace->bookings()
            ->whereBetween('date', [$request->start_date, $request->end_date])
            ->select('date', 'start_time', 'end_time', 'status')
            ->get();

        // Generate time slots (9 AM to 10 PM, 1-hour slots)
        $timeSlots = [];
        for ($hour = 9; $hour < 22; $hour++) {
            $timeSlots[] = sprintf('%02d:00', $hour);
        }

        // Group bookings by date
        $calendarData = [];
        $currentDate = $request->start_date;
        
        while ($currentDate <= $request->end_date) {
            $dayBookings = $bookings->where('date', $currentDate);
            
            // Generate availability for each time slot
            $timeSlotAvailability = [];
            foreach ($timeSlots as $slot) {
                $slotEnd = date('H:i', strtotime($slot . ' +1 hour'));
                
                $isBooked = $dayBookings->contains(function ($booking) use ($slot, $slotEnd) {
                    return ($booking->start_time <= $slot && $booking->end_time > $slot) ||
                           ($booking->start_time < $slotEnd && $booking->end_time >= $slotEnd) ||
                           ($booking->start_time >= $slot && $booking->end_time <= $slotEnd);
                });
                
                $booking = $dayBookings->first(function ($booking) use ($slot, $slotEnd) {
                    return ($booking->start_time <= $slot && $booking->end_time > $slot) ||
                           ($booking->start_time < $slotEnd && $booking->end_time >= $slotEnd) ||
                           ($booking->start_time >= $slot && $booking->end_time <= $slotEnd);
                });
                
                $timeSlotAvailability[] = [
                    'time' => $slot,
                    'is_available' => !$isBooked,
                    'status' => $isBooked ? $booking->status : null,
                    'status_color' => $this->getStatusColor($booking->status ?? null),
                ];
            }
            
            $calendarData[] = [
                'date' => $currentDate,
                'day_name' => date('l', strtotime($currentDate)),
                'day_number' => date('j', strtotime($currentDate)),
                'month' => date('F', strtotime($currentDate)),
                'bookings' => $dayBookings->map(function ($booking) {
                    return [
                        'start_time' => $booking->start_time,
                        'end_time' => $booking->end_time,
                        'status' => $booking->status,
                        'status_color' => $this->getStatusColor($booking->status),
                        'duration' => $this->calculateDuration($booking->start_time, $booking->end_time),
                    ];
                }),
                'time_slots' => $timeSlotAvailability,
                'is_available' => $dayBookings->isEmpty(),
                'total_bookings' => $dayBookings->count(),
                'available_slots' => count(array_filter($timeSlotAvailability, fn($slot) => $slot['is_available'])),
            ];
            
            $currentDate = date('Y-m-d', strtotime($currentDate . ' +1 day'));
        }

        return response()->json([
            'palace' => [
                'id' => $palace->id,
                'name' => $palace->name,
                'location' => $palace->location,
                'capacity' => $palace->capacity,
                'price_per_hour' => $palace->price_per_hour,
            ],
            'calendar' => $calendarData,
            'view' => $view,
            'time_slots' => $timeSlots,
            'summary' => [
                'total_days' => count($calendarData),
                'available_days' => count(array_filter($calendarData, fn($day) => $day['is_available'])),
                'booked_days' => count(array_filter($calendarData, fn($day) => !$day['is_available'])),
                'total_bookings' => $bookings->count(),
            ],
        ]);
    }

    private function getStatusColor($status)
    {
        return match($status) {
            'confirmed' => '#28a745', // Green
            'pending' => '#ffc107',   // Yellow
            'cancelled' => '#dc3545', // Red
            default => '#6c757d',     // Gray
        };
    }

    private function calculateDuration($startTime, $endTime)
    {
        $start = strtotime($startTime);
        $end = strtotime($endTime);
        $diff = $end - $start;
        return round($diff / 3600, 1); // Hours
    }
} 