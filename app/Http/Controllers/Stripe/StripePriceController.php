<?php

namespace App\Http\Controllers\Stripe;

use App\Http\Controllers\Response\ResponseController;
use Stripe\StripeClient;

class StripePriceController extends ResponseController
{
    private $stripe;

    public function __construct()
    {
        $this->stripe = new StripeClient(config('services.stripe.secret_key'));
    }

    public function list()
    {
        $prices = $this->stripe->prices->all(['limit' => 3]);

        return $this->sendSuccessResponse(
            data: $prices,
            message: 'Prices listed successfully'
        );
    }

    public function create()
    {
        $price = $this->stripe->prices->create([
            'currency' => 'usd',
            'unit_amount' => 1000,
            'recurring' => ['interval' => 'month'],
            'product_data' => ['name' => 'Gold Plan'],
        ]);

        return $this->sendCreatedResponse(
            data: $price,
            message: 'Price created successfully'
        );
    }

    public function retrieve($priceId)
    {
        $price = $this->stripe->prices->retrieve($priceId, []);

        return $this->sendSuccessResponse(
            data: $price,
            message: 'Price retrieved successfully'
        );
    }

    public function update($priceId)
    {
        $price = $this->stripe->prices->update(
            '{{PRICE_ID}}',
            ['metadata' => ['order_id' => '6735']]
        );

        return $this->sendSuccessResponse(
            data: $price,
            message: 'Price updated successfully'
        );
    }

    public function search()
    {
        $prices = $this->stripe->prices->search([
            'query' => 'active:\'true\' AND metadata[\'order_id\']:\'6735\'',
        ]);

        return $this->sendSuccessResponse(
            data: $prices,
            message: 'Prices listed successfully'
        );
    }
}
