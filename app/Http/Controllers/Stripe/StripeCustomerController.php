<?php

namespace App\Http\Controllers\Stripe;

use App\Http\Controllers\Response\ResponseController;
use Stripe\StripeClient;

class StripeCustomerController extends ResponseController
{
    private $stripe;

    public function __construct()
    {
        $this->stripe = new StripeClient(config('services.stripe.secret_key'));
    }

    public function listCustomers()
    {
        $customers = $this->stripe->customers->all(['limit' => 5]);

        return $this->sendSuccessResponse(
            data: $customers,
            message: 'Customers listed successfully'
        );
    }

    public function createCustomer()
    {
        $customer = $this->stripe->customers->create([
            'name' => 'John Doe',
            'address' => [
                'country' => 'US',
                'city' => 'San Fransisco',
            ],
            'preferred_locales' => ['EN', 'FR'],
        ]);

        return $this->sendCreatedResponse(
            data: $customer,
            message: 'Customer created successfully'
        );
    }

    public function retrieveCustomer($id)
    {
        $customer = $this->stripe->customers->retrieve($id);

        return $this->sendSuccessResponse(
            data: $customer,
            message: 'Customer retrieved successfully.'
        );
    }

    public function updateCustomer()
    {
        $customer = $this->stripe->customers->update(
            '{{CUSTOMER_ID}}',
            ['email' => 'jdoe@example.com']
        );

        return $this->sendSuccessResponse(
            data: $customer,
            message: 'Customer updated successfully.'
        );
    }

    public function search()
    {
        $customers = $this->stripe->customers->search(['query' => 'name:\'Jane Doe\'']);

        return $this->sendSuccessResponse(
            data: $customers,
            message: 'Customer searched successfully.'
        );
    }
}
