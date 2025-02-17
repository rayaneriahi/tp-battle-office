<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Mailer\Transport\TransportInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\HttpFoundation\Response;


class EmailController extends AbstractController
{
    public function send(TransportInterface $mailer, $email): Response {
        $email = (new Email())
            ->from('battle-office@example.com')
            ->to($email)
            ->subject('Purchase confirmation | BattleOffice')
            ->html('<p>The purchase as been perform succesfully !</p>');
        
        $mailer->send($email);

        return new Response('Email sent');
    }
}