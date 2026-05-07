<?php

namespace App\Http\Controllers\Stripe;

use App\Http\Controllers\Response\ResponseController;
use Stripe\StripeClient;

class StripeInvoiceController extends ResponseController
{
    private StripeClient $stripe;

    public function __construct()
    {
        $this->stripe = new StripeClient(config('services.stripe.secret_key'));
    }

    public function createInvoicePreview($id)
    {

        $invoice = $this->stripe->invoices->createPreview(['customer' => $id]);

        return $this->sendSuccessResponse(
            data: $invoice,
            message: 'Invoice preview created successfully.'
        );
    }

    public function create()
    {

        $invoice = $this->stripe->invoices->create(['customer' => '{{CUSTOMER_ID}}']);

        return $this->sendCreatedResponse(
            data: $invoice,
            message: 'Invoice created successfully.'
        );
    }

    public function update($id)
    {
        $invoice = $this->stripe->invoices->update(
            $id,
            ['metadata' => ['order_id' => '6735']]
        );

        return $this->sendSuccessResponse(
            data: $invoice,
            message: 'Invoice updated successfully.'
        );
    }

    public function retrieve($id)
    {
        $invoice = $this->stripe->invoices->retrieve($id);

        return $this->sendSuccessResponse(
            data: $invoice,
            message: 'Invoice retrieved successfully.'
        );
    }

    public function list()
    {
        $invoices = $this->stripe->invoices->all();

        return $this->sendSuccessResponse(
            data: $invoices,
            message: 'Invoices listed successfully.'
        );
    }

    public function deleteDraft($id)
    {

        $invoice = $this->stripe->invoices->delete($id, []);

        return $this->sendSuccessResponse(
            data: $invoice,
            message: 'Invoice draft deleted successfully.'
        );
    }

    public function attachPayment($id, $paymentIntentId)
    {

        $invoice = $this->stripe->invoices->attachPayment(
            $id,
            [
                'payment_intent' => $paymentIntentId,
                'expand' => ['payments'],
            ]
        );

        return $this->sendSuccessResponse(
            data: $invoice,
            message: 'Payment attached successfully.'
        );
    }

    public function finalize($id)
    {

        $invoice = $this->stripe->invoices->finalizeInvoice($id, []);

        return $this->sendSuccessResponse(
            data: $invoice,
            message: 'Invoice finalized successfully.'
        );
    }

    public function markUncollectible($id)
    {
        $invoice = $this->stripe->invoices->markUncollectible($id, []);

        return $this->sendSuccessResponse(
            data: $invoice,
            message: 'Invoice marked as uncollectible successfully.'
        );
    }

    public function pay($id)
    {
        $invoice = $this->stripe->invoices->pay($id);

        return $this->sendSuccessResponse(
            data: $invoice,
            message: 'Invoice paid successfully.'
        );
    }

    public function search()
    {
        $invoices = $this->stripe->invoices->search(['query' => 'total<1']);

        return $this->sendSuccessResponse(
            data: $invoices,
            message: 'Invoices searched successfully.'
        );
    }

    public function sendForManualPayment($id)
    {

        $invoice = $this->stripe->invoices->sendInvoice($id, []);

        return $this->sendSuccessResponse(
            data: $invoice,
            message: 'Invoice paid successfully.'
        );
    }

    public function voidInvoice($id)
    {

        $invoice = $this->stripe->invoices->sendInvoice($id, []);

        return $this->sendSuccessResponse(
            data: $invoice,
            message: 'Invoice voided successfully.'
        );
    }
}
