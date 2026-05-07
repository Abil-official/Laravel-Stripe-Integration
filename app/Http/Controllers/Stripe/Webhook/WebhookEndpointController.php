<?php

namespace App\Http\Controllers\Stripe\Webhook;

use App\Http\Controllers\Controller;
use App\Services\Stripe\WebhookEventService;
use Illuminate\Http\Request;

class WebhookEndpointController extends Controller
{
    public function __construct(private WebhookEventService $webhookEventService) {}

    public function __invoke(Request $request)
    {
        return $this->webhookEventService->processEvent($request->getContent(), $request->header('Stripe-Signature'));
    }
}
