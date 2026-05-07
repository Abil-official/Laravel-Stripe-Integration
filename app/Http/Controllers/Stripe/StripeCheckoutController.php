<?php

namespace App\Http\Controllers\Stripe;

use App\Http\Controllers\Response\ResponseController;
use Stripe\StripeClient;

class StripeCheckoutController extends ResponseController
{
    private StripeClient $stripe;

    public function __construct()
    {
        $this->stripe = new StripeClient(config('services.stripe.secret_key'));
    }

    public function create()
    {

        $session = $this->stripe->checkout->sessions->create([
            'success_url' => 'https://example.com/success',
            'line_items' => [
                [
                    'price' => '{{PRICE_ID}}',
                    'quantity' => 2,
                ],
            ],
            'mode' => 'payment',
        ]);

        return $this->sendSuccessResponse(
            data: $session,
            message: 'Fetched successfully.'
        );
    }

    public function update()
    {

        $session = $this->stripe->checkout->sessions->update(
            'cs_test_a11YYufWQzNY63zpQ6QSNRQhkUpVph4WRmzW0zWJO2znZKdVujZ0N0S22u',
            ['metadata' => ['order_id' => '6735']]
        );

        return $this->sendSuccessResponse(
            data: $session,
            message: 'Checkout updated successfully.'
        );
    }

    public function retrieve($id)
    {

        $session = $this->stripe->checkout->sessions->retrieve(
            $id,
            ['metadata' => ['order_id' => '6735']]
        );

        return $this->sendSuccessResponse(
            data: $session,
            message: 'Checkout retrieved successfully.'
        );
    }

    public function retrieveLineItems($id)
    {

        $lineItems = $this->stripe->checkout->sessions->allLineItems(
            $id,
            []
        );

        return $this->sendSuccessResponse(
            data: $lineItems,
            message: 'Checkout line items retrieved successfully.'
        );
    }

    public function list()
    {

        $sessions = $this->stripe->checkout->sessions->all([
            'limit' => 10,
        ]);

        return $this->sendSuccessResponse(
            data: $sessions,
            message: 'Checkout sessions listed successfully.'
        );
    }

    public function expire($id)
    {

        $session = $this->stripe->checkout->sessions->expire(
            $id
        );

        return $this->sendSuccessResponse(
            data: $session,
            message: 'Checkout session expired successfully.'
        );
    }
}
