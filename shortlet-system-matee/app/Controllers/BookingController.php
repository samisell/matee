<?php

namespace App\Controllers;

use App\Core\App;
use App\Core\Auth;
use App\Core\Request;
use App\Models\Booking;
use App\Models\Property;

class BookingController
{
    public function store()
    {
        Auth::check();

        $property = Property::find(Request::get('property_id'));

        if (!$property) {
            return view('404');
        }

        // Check for booking conflicts
        $propertyId = Request::get('property_id');
        $startDate = Request::get('start_date');
        $endDate = Request::get('end_date');

        $existingBooking = Booking::where('property_id', $propertyId)
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where('start_date', '<', $endDate)
                      ->where('end_date', '>', $startDate);
            })
            ->first();

        if ($existingBooking) {
            $_SESSION['error_message'] = 'Sorry, the selected dates are not available.';
            return redirect('/dashboard#book-stay');
        }

        $booking = new Booking();
        $booking->guest_id = Auth::id();
        $booking->property_id = $property->id;
        $booking->start_date = Request::get('start_date');
        $booking->end_date = Request::get('end_date');
        $booking->total_amount = $property->nightly_rate * (strtotime(Request::get('end_date')) - strtotime(Request::get('start_date'))) / (60 * 60 * 24);
        $booking->save();

        return redirect('/payment?booking_id=' . $booking->id);
    }
}