<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Setting;
use GuzzleHttp\Client;

class PaymentController
{
    public function process()
    {
        Auth::check();

        if (!isset($_SESSION['booking_id'])) {
            return redirect('/dashboard?error=missing_booking');
        }

        $booking = Booking::find($_SESSION['booking_id']);

        if (!$booking || $booking->guest_id !== Auth::id()) {
            return view('404');
        }

        switch ($booking->payment_method) {
            case 'flutterwave':
                $this->processFlutterwave($booking);
                break;
            case 'paystack':
                $this->processPaystack($booking);
                break;
            default:
                return redirect('/dashboard?error=invalid_payment_method');
        }
    }

    private function processFlutterwave(Booking $booking)
    {
        $settings = Setting::all()->pluck('value', 'key');
        $publicKey = $settings['flutterwave_public_key'];
        $secretKey = $settings['flutterwave_secret_key'];

        $client = new Client([
            'base_uri' => 'https://api.flutterwave.com/v3/',
            'headers' => [
                'Authorization' => 'Bearer ' . $secretKey,
                'Content-Type' => 'application/json',
            ]
        ]);

        $response = $client->post('payments', [
            'json' => [
                'tx_ref' => $booking->id . '-' . time(),
                'amount' => $booking->total_amount,
                'currency' => 'NGN',
                'redirect_url' => getenv('APP_URL') . '/payment/callback/flutterwave',
                'customer' => [
                    'email' => $booking->guest->email,
                    'name' => $booking->guest->name,
                ],
                'customizations' => [
                    'title' => 'Booking Payment',
                    'description' => 'Payment for booking at ' . $booking->property->title,
                ],
            ]
        ]);

        $body = json_decode($response->getBody()->getContents());

        if ($body->status === 'success') {
            header('Location: ' . $body->data->link);
            exit();
        }

        return redirect('/dashboard?error=payment_failed');
    }

    private function processPaystack(Booking $booking)
    {
        $settings = Setting::all()->pluck('value', 'key');
        $secretKey = $settings['paystack_secret_key'];

        $client = new Client([
            'base_uri' => 'https://api.paystack.co/',
            'headers' => [
                'Authorization' => 'Bearer ' . $secretKey,
                'Content-Type' => 'application/json',
            ]
        ]);

        $response = $client->post('transaction/initialize', [
            'json' => [
                'reference' => $booking->id . '-' . time(),
                'amount' => $booking->total_amount * 100, // Paystack expects amount in kobo
                'email' => $booking->guest->email,
                'callback_url' => getenv('APP_URL') . '/payment/callback/paystack',
            ]
        ]);

        $body = json_decode($response->getBody()->getContents());

        if ($body->status) {
            header('Location: ' . $body->data->authorization_url);
            exit();
        }

        return redirect('/dashboard?error=payment_failed');
    }

    public function show()
    {
        Auth::check();

        $booking = Booking::with('property')->find($_GET['booking_id']);

        if (!$booking || $booking->guest_id !== Auth::id()) {
            return view('404');
        }

        $settings = Setting::all()->pluck('value', 'key');

        return view('payment', [
            'booking' => $booking,
            'total_amount' => $booking->total_amount,
            'settings' => $settings
        ]);
    }

    public function upload()
    {
        Auth::check();

        $booking = Booking::find($_POST['booking_id']);

        if (!$booking || $booking->guest_id !== Auth::id()) {
            return view('404');
        }

        $receipt = $_FILES['receipt'];

        if ($receipt['error'] !== UPLOAD_ERR_OK) {
            return redirect('/payment?booking_id=' . $booking->id . '&error=upload_failed');
        }

        $ext = pathinfo($receipt['name'], PATHINFO_EXTENSION);
        $filename = 'receipt-' . $booking->id . '-' . time() . '.' . $ext;
        
        // Define paths
        $uploadDir = dirname(__DIR__, 2) . '/public/uploads/receipts/';
        $filePath = $uploadDir . $filename;
        $webPath = '/uploads/receipts/' . $filename;

        // Create directory if it doesn't exist
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        if (!move_uploaded_file($receipt['tmp_name'], $filePath)) {
            return redirect('/payment?booking_id=' . $booking->id . '&error=move_failed');
        }

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'amount' => $booking->total_amount,
            'gateway' => 'offline',
            'status' => 'success',
            'currency' => 'NGN',
            'gateway_response' => json_encode(['receipt_path' => $webPath]),
        ]);

        $booking->payment_id = $payment->id;
        $booking->status = 'pending'; // Or 'confirmed' if payment is considered complete
        $booking->save();

        return redirect('/dashboard?payment=success');
    }

    public function paymentCallbackFlutterwave()
    {
        if (isset($_GET['status']) && $_GET['status'] === 'successful') {
            $transactionId = $_GET['transaction_id'];

            $settings = Setting::all()->pluck('value', 'key');
            $secretKey = $settings['flutterwave_secret_key'];

            $client = new Client([
                'base_uri' => 'https://api.flutterwave.com/v3/',
                'headers' => [
                    'Authorization' => 'Bearer ' . $secretKey,
                    'Content-Type' => 'application/json',
                ]
            ]);

            $response = $client->get('transactions/' . $transactionId . '/verify');
            $body = json_decode($response->getBody()->getContents());

            if ($body->status === 'success' && $body->data->status === 'successful') {
                $txRef = $body->data->tx_ref;
                $bookingId = explode('-', $txRef)[0];

                $booking = Booking::find($bookingId);
                $booking->status = 'confirmed';
                $booking->save();

                Payment::create([
                    'booking_id' => $booking->id,
                    'amount' => $body->data->amount,
                    'gateway' => 'flutterwave',
                    'status' => 'success',
                    'currency' => $body->data->currency,
                    'gateway_response' => json_encode($body->data),
                ]);

                return redirect('/dashboard?payment=success');
            }
        }

        return redirect('/dashboard?error=payment_failed');
    }

    public function paymentCallbackPaystack()
    {
        if (isset($_GET['reference'])) {
            $reference = $_GET['reference'];

            $settings = Setting::all()->pluck('value', 'key');
            $secretKey = $settings['paystack_secret_key'];

            $client = new Client([
                'base_uri' => 'https://api.paystack.co/',
                'headers' => [
                    'Authorization' => 'Bearer ' . $secretKey,
                    'Content-Type' => 'application/json',
                ]
            ]);

            $response = $client->get('transaction/verify/' . $reference);
            $body = json_decode($response->getBody()->getContents());

            if ($body->status && $body->data->status === 'success') {
                $bookingId = explode('-', $reference)[0];

                $booking = Booking::find($bookingId);
                $booking->status = 'confirmed';
                $booking->save();

                Payment::create([
                    'booking_id' => $booking->id,
                    'amount' => $body->data->amount / 100,
                    'gateway' => 'paystack',
                    'status' => 'success',
                    'currency' => $body->data->currency,
                    'gateway_response' => json_encode($body->data),
                ]);

                return redirect('/dashboard?payment=success');
            }
        }

        return redirect('/dashboard?error=payment_failed');
    }
}