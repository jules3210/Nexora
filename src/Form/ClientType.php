<?php

namespace App\Form;

use App\Entity\Client;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ClientType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('lastname', TextType::class, [
                'label' => false,
                'attr'  => ['placeholder' => 'Nom'],
            ])
            ->add('firstname', TextType::class, [
                'label' => false,
                'attr'  => ['placeholder' => 'Prénom'],
            ])
            ->add('email', EmailType::class, [
                'label' => false,
                'attr'  => ['placeholder' => 'Adresse Mail'],
            ])
            ->add('phoneNumber', TextType::class, [
                'label'    => false,
                'required' => false,
                'attr'     => ['placeholder' => 'Téléphone (optionnel)'],
            ])
            ->add('entreprise', TextType::class, [
                'label' => false,
                'attr'  => ['placeholder' => 'Entreprise'],
            ])
            ->add('isActif', CheckboxType::class, [
                'label'    => 'Compte actif ?',
                'required' => false,
                'mapped'   => false,
                'data'     => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Client::class,
        ]);
    }
}
