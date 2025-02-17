<?php

namespace App\Form;

use App\Entity\Address;
use App\Entity\Purchase;
use PharIo\Manifest\Email;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;

class PurchaseType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('product', ChoiceType::class, [
                'choices' => [
                    6490 => '10 Nerf© Elite Jolt',
                    5190 => '4 Nerf© Elite Disruptor',
                    3990 => '1 Nerf© Elite Rapid Strike',
                ],
            'expanded' => true, // Affiche des boutons radio au lieu d’un select
                'multiple' => false, // Un seul choix possible
            ])
            ->add('email')
            ->add('confirmationEmail', EmailType::class, [
                'mapped' => false,
            ])
            ->add('billingAddress', AddressType::class)
            ->add('deliveryAddress', AddressType::class, [
                'required' => false,
            ])
            ->add('paymentStatus', HiddenType::class, [
                'data' => 'WAITING',
                'mapped' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Purchase::class,
        ]);
    }
}
