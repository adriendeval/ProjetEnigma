<?php

namespace App\Form;

use App\Entity\Enigma;
use App\Entity\Thumbnail;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ThumbnailType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('image', null, [
                'label' => 'Image',
            ])
            ->add('information', null, [
                'label' => 'Information',
            ])
            ->add('enigmas', EntityType::class, [
                'class' => Enigma::class,
                'choice_label' => 'id',
                'multiple' => true,
                'label' => 'Énigmes',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Thumbnail::class,
        ]);
    }
}
