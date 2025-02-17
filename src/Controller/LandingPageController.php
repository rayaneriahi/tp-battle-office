<?php

namespace App\Controller;

use App\Entity\Purchase;
use App\Repository\PurchaseRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Form\PurchaseType;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Mailer\Transport\TransportInterface;
use App\Controller\EmailController;
use App\Controller\ApiCommerceController;

class LandingPageController extends AbstractController
{
    private LoggerInterface $logger;

    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
    }

    #[Route('/', name: 'landing_page')]
    public function index(Request $request, EntityManagerInterface $entityManager, TransportInterface $mailer, ): Response
    {
        $purchase = new Purchase();
        $form = $this->createForm(PurchaseType::class, $purchase);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $deliveryAddress = $form->get('deliveryAddress')->getData();
            $deliveryAddress->getFirstname() === null ? $purchase->setDeliveryAddress(null) :  null;
            
            if ($form->get('email')->getData() === $form->get('confirmationEmail')->getData()) {

                // register the purchase in the database
                $entityManager->persist($purchase);
                $entityManager->flush();

                // send the order to the API
                $api = new ApiCommerceController();
                $order = $api->createOrder($purchase);
                $sendOrderResponse = $api->sendOrder($order);

                if ($form->get('paymentStatus')->getData() === 'PAID') {

                    // update the order status in the API
                    $orderId = json_decode($sendOrderResponse->getContent(), true)['order_id'];
                    $updateOrderResponse = $api->updateOrderStatus($orderId);

                    // send the confirmation email to the customer
                    $email = new EmailController();
                    $emailResponse = $email->send($mailer, $purchase->getEmail());

                    return $this->redirectToRoute('confirmation', [
                        'id' => $purchase->getId(),
                        'send_order_status' => $sendOrderResponse->getStatusCode(),
                        'update_order_status' => $updateOrderResponse->getStatusCode(),
                        'send_email' => $emailResponse->getContent(),
                    ]);
                }

                return $this->redirectToRoute('confirmation', [
                    'id' => $purchase->getId(),
                    'send_order_status' => $sendOrderResponse->getStatusCode(),
                ]);
            } 
        }

        if ($form->isSubmitted() && !$form->isValid()) {
            $this->logger->error('Error in the form', ['id' => $purchase->getId(), 'product' => $purchase->getProduct(), 'email' => $purchase->getEmail()]);
        }

        return $this->render('landing_page/index_new.html.twig', [
            'purchase' => $purchase,
            'form' => $form,
        ]);
    }

    #[Route('/confirmation/{id}/{send_order_status}/{update_order_status}/{send_email}', name: 'confirmation')]
    public function confirmation(int $id, int $send_order_status, ?int $update_order_status = null, ?string $send_email = 'null', PurchaseRepository $repository): Response
    {
        $order = $repository->find($id);

        $this->logger->notice('New purchase succesfully save in BDD', ['id' => $order->getId(), 'product' => $order->getProduct(), 'email' => $order->getEmail()]);

        $send_order_status === 200 
            ? $this->logger->notice('Order send to the API', ['id' => $order->getId(), 'product' => $order->getProduct(), 'email' => $order->getEmail()])
            : $this->logger->error('Error when sending the order to the API', ['id' => $order->getId(), 'product' => $order->getProduct(), 'email' => $order->getEmail()]);

        $update_order_status === 200 && $update_order_status !== null
            ? $this->logger->notice('Order status updated in the API', ['id' => $order->getId(), 'product' => $order->getProduct(), 'email' => $order->getEmail()])
            : $this->logger->error('Error when updating the order status in the API', ['id' => $order->getId(), 'product' => $order->getProduct(), 'email' => $order->getEmail()]);

        $send_email === 'Email sent' && $send_email !== 'null'
            ? $this->logger->notice('Email sent', ['id' => $order->getId(), 'product' => $order->getProduct(), 'email' => $order->getEmail()])
            : $this->logger->error('Error when sending the email', ['id' => $order->getId(), 'product' => $order->getProduct(), 'email' => $order->getEmail()]);

        return $this->render('landing_page/confirmation.html.twig');
    }
}