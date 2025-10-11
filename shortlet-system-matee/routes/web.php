<?php

$router->get('', 'PageController@home');
$router->get('gallery', 'PageController@gallery');
$router->get('pricing', 'PageController@pricing');
$router->get('contact', 'PageController@contact');
$router->get('faq', 'PageController@faq');
$router->get('instructions', 'PageController@instructions');
$router->get('product-details', 'PageController@productDetails');

// Auth routes
$router->get('login', 'AuthController@showLoginForm');
$router->post('login', 'AuthController@login');
$router->get('register', 'AuthController@showRegistrationForm');
$router->post('register', 'AuthController@register');
$router->get('verify-otp', 'AuthController@showOtpForm');
$router->post('verify-otp', 'AuthController@verifyOtp');
$router->post('resend-otp', 'AuthController@resendOtp');
$router->get('logout', 'AuthController@logout');

// Dashboard
$router->get('properties', 'PagesController@properties');
$router->get('booking', 'PagesController@booking');
$router->post('booking', 'BookingController@store');
$router->get('api/bookings', 'Api\\BookingController@index');

$router->get('admin', 'AdminController@index');
$router->get('admin/bookings', 'AdminController@bookings');
$router->get('admin/payments', 'AdminController@payments');
$router->post('admin/payments/approve', 'AdminController@approvePayment');
$router->get('admin/calendar', 'AdminController@calendar');
$router->get('admin/settings', 'AdminController@settings');
$router->post('admin/settings', 'AdminController@settings');

$router->get('api/bookings/{property_id}', 'ApiController@getBookedDates');
$router->get('dashboard', 'DashboardController@user');
$router->post('dashboard', 'DashboardController@user');
$router->post('dashboard/change-password', 'DashboardController@changePassword');

// Payment
$router->get('payment', 'PaymentController@show');
$router->post('payment/upload', 'PaymentController@upload');
$router->post('payment/process', 'PaymentController@process');
$router->get('payment/callback/flutterwave', 'PaymentController@paymentCallbackFlutterwave');
$router->get('payment/callback/paystack', 'PaymentController@paymentCallbackPaystack');