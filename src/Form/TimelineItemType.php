<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TimelineItemType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('date', TextType::class, [
                'label' => 'Année/Date',
                'required' => false,
                'attr' => [
                    'class' => 'w-full mb-2 px-3 py-2 border-2 border-gray-200 rounded-lg focus:border-blue-500',
                    'placeholder' => 'ex: 1956'
                ]
            ])
            ->add('text', TextType::class, [
                'label' => 'Événement',
                'attr' => [
                    'class' => 'w-full mb-2 px-3 py-2 border-2 border-gray-200 rounded-lg focus:border-blue-500',
                    'placeholder' => 'Description de l\'événement'
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Configure your form options here
        ]);
    }
}
