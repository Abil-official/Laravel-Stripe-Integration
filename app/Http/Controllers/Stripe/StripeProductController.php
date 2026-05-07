<?php

namespace App\Http\Controllers\Stripe;

use App\Http\Controllers\Response\ResponseController;
use Stripe\StripeClient;

class StripeProductController extends ResponseController
{
    private $stripe;

    public function __construct()
    {
        $this->stripe = new StripeClient(config('services.stripe.secret_key'));
    }

    public function list()
    {
        $products = $this->stripe->products->all(['limit' => 3]);

        return $this->sendSuccessResponse(
            data: $products,
            message: 'Products listed successfully'
        );
    }

    public function create()
    {
        $product = $this->stripe->products->create(['name' => 'Gold Plan']);

        return $this->sendCreatedResponse(
            data: $product,
            message: 'Product created successfully'
        );
    }

    public function update($productId)
    {
        $product = $this->stripe->products->update(
            $productId,
            ['metadata' => ['order_id' => '6735']]
        );

        return $this->sendSuccessResponse(
            data: $product,
            message: 'Product updated successfully'
        );
    }

    public function retrieve($id)
    {
        $product = $this->stripe->products->retrieve($id);

        return $this->sendSuccessResponse(
            data: $product,
            message: 'Product retrieved successfully'
        );
    }

    public function search()
    {
        $products = $this->stripe->products->search([
            'query' => 'active:\'true\' AND metadata[\'order_id\']:\'6735\'',
        ]);

        return $this->sendSuccessResponse(
            data: $products,
            message: 'Products searched successfully'
        );
    }

    public function delete($productId)
    {
        $product = $this->stripe->products->delete($productId);

        return $this->sendSuccessResponse(
            data: $product,
            message: 'Product deleted successfully'
        );
    }
}
