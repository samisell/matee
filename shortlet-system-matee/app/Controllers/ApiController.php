<?php

namespace App\Controllers;

use App\Models\Booking;

class ApiController
{
    public function getBookedDates($property_id)
    {
        $bookings = Booking::where('property_id', $property_id)->get();
        $booked_dates = [];

        foreach ($bookings as $booking) {
            $start_date = new \DateTime($booking->start_date);
            $end_date = new \DateTime($booking->end_date);
            $interval = new \DateInterval('P1D');
            $daterange = new \DatePeriod($start_date, $interval, $end_date);

            foreach ($daterange as $date) {
                $booked_dates[] = $date->format('Y-m-d');
            }
        }

        return json($booked_dates);
    }
}