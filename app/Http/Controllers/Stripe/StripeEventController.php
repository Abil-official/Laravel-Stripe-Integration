<?php

namespace App\Http\Controllers\Stripe;

use App\Http\Controllers\Response\ResponseController;
use Stripe\StripeClient;

class StripeEventController extends ResponseController
{
    public $stripe;

    public function __construct()
    {
        $this->stripe = new StripeClient(config('services.stripe.secret_key'));
    }

    public function list()
    {
        $events = $this->stripe->events->all(['limit' => 3]);

        return $this->sendSuccessResponse(
            data: $events,
            message: 'Events listed successfully'
        );
    }

    public function retrieve($eventId)
    {
        $event = $this->stripe->events->retrieve($eventId, []);

        return $this->sendSuccessResponse(
            data: $event,
            message: 'Event retrieved successfully'
        );
    }
}
