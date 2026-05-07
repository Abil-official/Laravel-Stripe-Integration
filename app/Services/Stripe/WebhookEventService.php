<?php

namespace App\Services\Stripe;

use Log;
use Stripe\Event;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Webhook;

class WebhookEventService
{
    private string $config;

    public function __construct()
    {
        $this->config = config('services.stripe.webhook.secret');
    }

    public function processEvent($payload, $sigHeader)
    {

        $endpointSecret = $this->config;
        Log::info('Payload: '.$payload);
        Log::info('Signature: '.$sigHeader);
        try {
            // 2. Verify the signature using the Stripe SDK
            $event = Webhook::constructEvent(
                $payload,
                $sigHeader,
                $endpointSecret
            );
            Log::info('Event: '.$event);
        } catch (\UnexpectedValueException $e) {
            // Invalid payload
            return response()->json(['error' => 'Invalid payload'], 400);
        } catch (SignatureVerificationException $e) {
            // Invalid signature
            return response()->json(['error' => 'Invalid signature'], 400);
        }
        // 3. Handle the event type
        // This is where you map the Stripe events to your database logic
        switch ($event->type) {
            case 'payment_intent.succeeded':
                $paymentIntent = $event->data->object;
                Log::info('PaymentIntent was successful!', ['id' => $paymentIntent->id]);
                // TODO: Update your order status in DB
                break;
            case 'payment_method.attached':
                $paymentMethod = $event->data->object;
                // TODO: Handle payment method attachment
                break;
            default:
                Log::info('Received unhandled event type '.$event->type);
        }

        // 4. Return a 200 response to acknowledge receipt
        return response()->json(['status' => 'success'], 200);
    }
}
