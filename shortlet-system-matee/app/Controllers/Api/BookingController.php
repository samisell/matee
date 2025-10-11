<?php

namespace App\Controllers\Api;

use App\Models\Booking;

class BookingController
{
    public function index()
    {
        header('Content-Type: application/json');
        $bookings = Booking::all();
        $events = [];
        foreach ($bookings as $booking) {
            $events[] = [
                'title' => $booking->property->title,
                'start' => $booking->start_date,
                'end' => $booking->end_date,
                'description' => 'Booking for ' . $booking->property->title,
            ];
        }
        echo json_encode($events);
    }
}