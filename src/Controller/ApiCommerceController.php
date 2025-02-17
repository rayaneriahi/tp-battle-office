<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpClient\HttpClient;

class ApiCommerceController extends AbstractController
{
    private $client;

    public function __construct()
    {
        $this->client = HttpClient::create();
    }

    public function createOrder($purchase): array {

        $order = [
            'id' => $purchase->getId(),
            'product' => $purchase->getProduct(),
            'payment_method' => 'stripe',
            'status' => 'WAITING',
            'client' => [
                'firstname' => $purchase->getBillingAddress()->getFirstname(),
                'lastname' => $purchase->getBillingAddress()->getLastname(),
                'email' => $purchase->getEmail()
            ],
            'addresses' => [
                'billing' => [
                    'address_line1' => $purchase->getBillingAddress()->getAddress(),
                    'address_line2' => $purchase->getBillingAddress()->getComplementAddress(),
                    'city' => $purchase->getBillingAddress()->getCity(),
                    'zipcode' => $purchase->getBillingAddress()->getPostalCode(),
                    'country' => $purchase->getBillingAddress()->getCountry(),
                    'phone' => $purchase->getBillingAddress()->getPhone()
                ]
            ]
        ];

        if ($purchase->getDeliveryAddress() !== null) {

            $order['addresses']['shipping'] = [
                'address_line1' => $purchase->getDeliveryAddress()->getAddress(),
                'address_line2' => $purchase->getDeliveryAddress()->getComplementAddress(),
                'city' => $purchase->getDeliveryAddress()->getCity(),
                'zipcode' => $purchase->getDeliveryAddress()->getPostalCode(),
                'country' => $purchase->getDeliveryAddress()->getCountry(),
                'phone' => $purchase->getDeliveryAddress()->getPhone()
            ];

        } else {

            $order['addresses']['shipping'] = [
                'address_line1' => 'null',
                'address_line2' => 'null',
                'city' => 'null',
                'zipcode' => 'null',
                'country' => 'null',
                'phone' => 'null'
            ];
        }

        return $order;
    }

    public function sendOrder($order): Response {

        $response = $this->client->request('POST', 'https://api-commerce.simplon-roanne.com/order', [
            'headers' => [
                'Content-Type' => 'application/json',
            ],
            'auth_bearer' => 'mJxTXVXMfRzLg6ZdhUhM4F6Eutcm1ZiPk4fNmvBMxyNR4ciRsc8v0hOmlzA0vTaX',
            'json' => [
                "order" => [
                    "id" => $order['id'],
                    "product" => $order['product'],
                    "payment_method" => $order['payment_method'],
                    "status" => $order['status'],
                    "client" => [
                        "firstname" => $order['client']['firstname'],
                        "lastname" => $order['client']['lastname'],
                        "email" => $order['client']['email'],
                    ],
                    "addresses" => [
                        "billing" => [
                            "address_line1" => $order['addresses']['billing']['address_line1'],
                            "address_line2" => $order['addresses']['billing']['address_line2'],
                            "city" => $order['addresses']['billing']['city'],
                            "zipcode" => $order['addresses']['billing']['zipcode'],
                            "country" => $order['addresses']['billing']['country'],
                            "phone" => $order['addresses']['billing']['phone']
                        ],
                        "shipping" => [
                            "address_line1" => $order['addresses']['shipping']['address_line1'],
                            "address_line2" => $order['addresses']['shipping']['address_line2'],
                            "city" => $order['addresses']['shipping']['city'],
                            "zipcode" => $order['addresses']['shipping']['zipcode'],
                            "country" => $order['addresses']['shipping']['country'],
                            "phone" => $order['addresses']['shipping']['phone']
                        ]
                    ]
                ]
            ]
        ]);

        return new Response($response->getContent(), $response->getStatusCode());
    }

    public function updateOrderStatus($id): Response {

        $client = HttpClient::create();
        $response = $client->request('POST', "https://api-commerce.simplon-roanne.com/order/{$id}/status", [
            'headers' => [
                'Content-Type' => 'application/json',
            ],
            'auth_bearer' => 'mJxTXVXMfRzLg6ZdhUhM4F6Eutcm1ZiPk4fNmvBMxyNR4ciRsc8v0hOmlzA0vTaX',
            'json' => [
                    "status" => "PAID"  
            ]
        ]);
        
        return new Response($response->getContent(), $response->getStatusCode());
    }
}