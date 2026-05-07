<?php

namespace App\Http\Controllers\Stripe;

use App\Http\Controllers\Response\ResponseController;
use Stripe\StripeClient;

class StripePaymentLinkController extends ResponseController
{
    private StripeClient $stripe;

    public function __construct()
    {
        $this->stripe = new StripeClient(config('services.stripe.secret_key'));
    }

    public function create()
    {

        $paymentLink = $this->stripe->paymentLinks->create([
            'line_items' => [
                [
                    'price' => '{{PRICE_ID}}',
                    'quantity' => 1,
                ],
            ],
        ]);

        return $this->sendCreatedResponse(data: $paymentLink, message: 'Created successfully.');

    }

    public function update($id)
    {

        $paymentLink = $this->stripe->paymentLinks->update(
            $id,
            ['metadata' => ['order_id' => '6735']]
        );

        return $this->sendSuccessResponse(data: $paymentLink, message: 'Updated successfully.');

    }

    public function retrieve($id)
    {
        $paymentLink = $this->stripe->paymentLinks->retrieve(
            $id,
            []
        );

        return $this->sendSuccessResponse(data: $paymentLink, message: 'Retrieved successfully.');
    }

    public function retrieveLineItems($id)
    {
        $lineItems = $this->stripe->paymentLinks->allLineItems(
            $id,
            []
        );

        return $this->sendSuccessResponse(data: $lineItems, message: 'Line items retrieved successfully.');
    }

    public function list()
    {
        $paymentLinks = $this->stripe->paymentLinks->all();

        return $this->sendSuccessResponse(data: $paymentLinks, message: 'Payment links listed successfully.');

    }
}
