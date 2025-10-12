<?php

namespace App\Controllers;

use Illuminate\Database\Capsule\Manager as Capsule;
use App\Models\Property;
use App\Models\Booking;

class DashboardController
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        // Protect this controller
        if (!isset($_SESSION['user'])) {
            header('Location: /login');
            exit();
        }
    }

    public function user()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // The user() method in DashboardController can handle multiple POST actions.
            // We can check for a specific form submission to decide what to do.
            // Here, we assume a form field like <input type="hidden" name="action" value="create_booking">
            // is used to differentiate a booking request from a profile update.
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['action']) && $_POST['action'] === 'create_booking') {
                if (isset($_POST['payment_method']) && $_POST['payment_method'] !== 'offline') {
                    // The form submission will be handled by the PaymentController, so we can just create the booking and redirect
                    $booking = new Booking();
                    $booking->guest_id = $_SESSION['user']['id'];
                    $booking->property_id = $_POST['property_id'];
                    $booking->start_date = $_POST['start_date'];
                    $booking->end_date = $_POST['end_date'];
                    $booking->number_of_guests = $_POST['number_of_guests'];

                    $property = Property::find($_POST['property_id']);
                    if (!$property) {
                        $_SESSION['error_message'] = 'Property not found.';
                        header('Location: /dashboard');
                        exit();
                    }

                    $start_date = new \DateTime($_POST['start_date']);
                    $end_date = new \DateTime($_POST['end_date']);
                    $number_of_nights = $end_date->diff($start_date)->format("%a");
                    $booking->total_amount = $property->price * $number_of_nights;

                    $booking->payment_method = $_POST['payment_method'];
                    $booking->status = 'pending';
                    $booking->save();

                    $_SESSION['booking_id'] = $booking->id;

                    header('Location: /payment/process');
                    exit();
                }
            }
        }

            // Default POST action is to update the profile
            $this->updateProfile();
        }

        // Fetch data for the dashboard
        $user = $_SESSION['user'];

        $upcoming_bookings_count = \App\Models\Booking::where('guest_id', $user['id'])
            ->where('start_date', '>', date('Y-m-d'))
            ->count();

        $past_bookings_count = \App\Models\Booking::where('guest_id', $user['id'])
            ->where('end_date', '<', date('Y-m-d'))
            ->count();

        $properties = Property::all();

        $bookings = Booking::with('property')->where('guest_id', $user['id'])->get();

        // Pass data to the view
        return view('dashboard', [
            'user' => $user,
            'upcoming_bookings_count' => $upcoming_bookings_count,
            'past_bookings_count' => $past_bookings_count,
            'properties' => $properties,
            'bookings' => $bookings
        ]);
    }

    public function updateProfile()
    {
        $user_id = $_SESSION['user']['id'];
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';

        // Handle profile picture upload
        $profile_picture_path = $_SESSION['user']['profile_picture'] ?? null;
        if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            if (in_array($_FILES['profile_picture']['type'], $allowed_types)) {
                if ($_FILES['profile_picture']['size'] < 5000000) { // 5MB
                    $upload_dir = 'uploads/profile_pictures/';
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }
                    $file_extension = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
                    $profile_picture_path = $upload_dir . uniqid() . '.' . $file_extension;
                    move_uploaded_file($_FILES['profile_picture']['tmp_name'], $profile_picture_path);
                } else {
                    $_SESSION['error_message'] = 'File is too large.';
                    header('Location: /dashboard');
                    exit();
                }
            } else {
                $_SESSION['error_message'] = 'Invalid file type.';
                header('Location: /dashboard');
                exit();
            }
        }

        // Validation
        if (empty($name) || empty($email) || empty($phone)) {
            $_SESSION['error_message'] = 'All fields are required.';
            header('Location: /dashboard');
            exit();
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error_message'] = 'Invalid email format.';
            header('Location: /dashboard');
            exit();
        }

        // Check if email is already taken by another user
        $existingUser = Capsule::table('users')->where('email', $email)->where('id', '!=', $user_id)->first();
        if ($existingUser) {
            $_SESSION['error_message'] = 'Email is already in use by another account.';
            header('Location: /dashboard');
            exit();
        }

        try {
            Capsule::table('users')->where('id', $user_id)->update([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'profile_picture' => $profile_picture_path,
            ]);

            // Update session data
            $_SESSION['user']['name'] = $name;
            $_SESSION['user']['email'] = $email;
            $_SESSION['user']['phone'] = $phone;
            $_SESSION['user']['profile_picture'] = $profile_picture_path;

            $_SESSION['success_message'] = 'Profile updated successfully!';
        } catch (\Exception $e) {
            $_SESSION['error_message'] = 'An error occurred while updating your profile. Please try again.';
            // Log the error
            // error_log($e->getMessage());
        }

        header('Location: /dashboard');
        exit();
    }

    public function changePassword()
    {
        $user_id = $_SESSION['user']['id'];
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            $_SESSION['error_message'] = 'All password fields are required.';
            header('Location: /dashboard#profile');
            exit();
        }

        if ($new_password !== $confirm_password) {
            $_SESSION['error_message'] = 'New passwords do not match.';
            header('Location: /dashboard#profile');
            exit();
        }

        $user = Capsule::table('users')->where('id', $user_id)->first();

        if (!password_verify($current_password, $user->password)) {
            $_SESSION['error_message'] = 'Incorrect current password.';
            header('Location: /dashboard#profile');
            exit();
        }

        try {
            Capsule::table('users')->where('id', $user_id)->update([
                'password' => password_hash($new_password, PASSWORD_BCRYPT),
            ]);

            $_SESSION['success_message'] = 'Password updated successfully!';
        } catch (\Exception $e) {
            $_SESSION['error_message'] = 'An error occurred while updating your password. Please try again.';
        }

        header('Location: /dashboard#profile');
        exit();
    }
}