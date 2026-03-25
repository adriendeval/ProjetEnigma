<?php

namespace App\Form;

use App\Entity\Enigma;
use App\Entity\Game;
use App\Entity\Thumbnail;
use App\Entity\Type;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EnigmaType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // ->add('order_number', null, [
            //     'label' => 'Ordre',
            // ])
            ->add('title', null, [
                'label' => 'Titre',
            ])
            ->add('instruction', null, [
                'label' => 'Instructions',
            ])
            ->add('secret_code', null, [
                'label' => 'Code secret',
            ])
            ->add('type', EntityType::class, [
                'class' => Type::class,
                'choice_label' => 'label',
                'label' => 'Type',
            ])
            ->add('thumbnail', EntityType::class, [
                'class' => Thumbnail::class,
                'choice_label' => 'id',
                'multiple' => true,
                'label' => 'Image principale',
                'help' => 'Image affichée sur la page d\'accueil de l\'énigme.',
                'required' => false,
            ])
            ->add('game', EntityType::class, [
                'class' => Game::class,
                'choice_label' => 'title',
                'label' => 'Thème',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Enigma::class,
        ]);
    }
}
