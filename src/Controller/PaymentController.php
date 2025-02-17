<?php

namespace App\Controller;

$_POST['items'] = [
    [
        'id' => 'nerf_1',
        'amount' => 200,
    ],
];

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class PaymentController extends AbstractController
{
    #[Route('/payment/create', name: 'payment_create')]
    public function create(Request $request): JsonResponse
    {
        $stripeSecretKey = $this->getParameter('stripe_secret_key');
        $stripe = new \Stripe\StripeClient($stripeSecretKey);
        
        $amount = intval(json_decode(file_get_contents('php://input'), true)['item']['amount']);

        $paymentIntent = $stripe->paymentIntents->create([
            'amount' => $amount,
            'currency' => 'eur',
            'automatic_payment_methods' => [ 'enabled' => true ]
        ]);

        return new JsonResponse($paymentIntent);
    }
}















 // $stripeSecretKey = $this->getParameter('stripe_secret_key');

        // $stripe = new \Stripe\StripeClient($stripeSecretKey);

        // header('Content-Type: application/json');

        // try {
        //     // retrieve JSON from POST body
        //     // $jsonStr = file_get_contents('php://input');
        //     // $jsonObj = json_decode($jsonStr);

        //     $item = [
        //         'id' => 'nerf_1',
        //         'amount' => 200,
        //     ];

        //     // Create a PaymentIntent with amount and currency
        //     $paymentIntent = $stripe->paymentIntents->create([
        //         'amount' => $item['amount'],
        //         'currency' => 'eur',
        //         // In the latest version of the API, specifying the `automatic_payment_methods` parameter is optional because Stripe enables its functionality by default.
        //         'automatic_payment_methods' => [
        //             'enabled' => true,
        //         ],
        //     ]);

        //     $output = [
        //         'clientSecret' => $paymentIntent->client_secret,
        //     ];

        //     $output = json_encode($output);
        // } catch (CardException $e) {
        //     http_response_code(500);
        //     $output = json_encode(['error' => $e->getMessage()]);
        // }

        // return new JsonResponse($paymentIntent);