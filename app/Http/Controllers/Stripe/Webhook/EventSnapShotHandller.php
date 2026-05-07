<?php

use Stripe\Event;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Webhook;

// Replace this endpoint secret with your unique endpoint secret key
// If you're testing with the CLI, run 'stripe listen' to find the secret key
// # If you defined your endpoint using the API or the Dashboard, check your webhook settings for your endpoint secret: https://dashboard.stripe.com/webhooks
$endpoint_secret = config('services.stripe.webhook.secret');

$payload = @file_get_contents('php://input', true);
$event = null;

try {
    $event = Event::constructFrom(
        json_decode($payload, true)
    );
} catch (UnexpectedValueException $e) {
    // Invalid payload
    http_response_code(400);
    exit();
}

if ($endpoint_secret) {
    // Only verify the event if you've defined an endpoint secret
    // Otherwise, use the basic decoded event
    $sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'];
    try {
        $event = Webhook::constructEvent(
            $payload, $sig_header, $endpoint_secret
        );
    } catch (SignatureVerificationException $e) {
        // Invalid signature
        echo '⚠️  Webhook error while validating signature.';
        http_response_code(400);
        exit();
    }
}

// Handle the event
switch ($event->type) {
    case 'payment_intent.succeeded':
        $paymentIntent = $event->data->object; // contains a \Stripe\PaymentIntent
        // Then define and call a method to handle the successful payment intent.
        // handlePaymentIntentSucceeded($paymentIntent);
        break;
    case 'payment_method.attached':
        $paymentMethod = $event->data->object; // contains a \Stripe\PaymentMethod
        // Then define and call a method to handle the successful attachment of a PaymentMethod.
        // handlePaymentMethodAttached($paymentMethod);
        break;
        // ... handle other event types
    default:
        echo 'Received unknown event type '.$event->type;
}

http_response_code(200);
