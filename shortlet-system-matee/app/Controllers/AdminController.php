<?php

namespace App\Controllers;

use App\Models\Booking;
use App\Models\Setting;

class AdminController
{
    public function index()
    {
        $totalBookings = Booking::count();
        $totalRevenue = Booking::sum('total_amount');

        return view('admin/index', [
            'totalBookings' => $totalBookings,
            'totalRevenue' => $totalRevenue
        ]);
    }

    public function bookings()
    {
        $bookings = Booking::with(['guest', 'property'])->get();

        return view('admin/bookings', [
            'bookings' => $bookings
        ]);
    }



    public function payments()
    {
        $bookings = Booking::where('payment_method', 'offline')->get();

        return view('admin/payments', compact('bookings'));
    }

    public function approvePayment()
    {
        $booking = Booking::find($_POST['booking_id']);
        $booking->payment_status = 'approved';
        $booking->save();

        return redirect('/admin/payments');
    }

    public function calendar()
    {
        return view('admin/calendar');
    }

    public function settings()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $keys = ['site_title', 'bank_name', 'account_number', 'account_name', 'flutterwave_public_key', 'flutterwave_secret_key', 'paystack_public_key', 'paystack_secret_key', 'smtp_host', 'smtp_port', 'smtp_user', 'smtp_pass'];
            foreach ($keys as $key) {
                if (isset($_POST[$key])) {
                    Setting::updateOrCreate(['key' => $key], ['value' => $_POST[$key]]);
                }
            }
            return redirect('/admin/settings');
        }

        $settings = Setting::all()->pluck('value', 'key');

        return view('admin/settings', compact('settings'));
    }
}