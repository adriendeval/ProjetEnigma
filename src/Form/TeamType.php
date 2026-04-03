<?php

namespace App\Form;

use App\Entity\Avatar;
use App\Entity\Game;
use App\Entity\Team;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TeamType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', null, [
                'label' => 'Nom de l\'équipe',
            ])
            // ->add('position', null, [
            //     'label' => 'Position',
            // ])
            // ->add('current_enigma', null, [
            //     'label' => 'Énigme actuelle',
            // ])
            // ->add('note', null, [
            //     'label' => 'Note',
            // ])
            ->add('avatar', EntityType::class, [
                'class' => Avatar::class,
                'choice_label' => 'filename',
                'label' => 'Avatar',
                'attr' => [
                    'placeholder' => 'Sélectionnez un avatar',
                ],
            ])
            // ->add('game', EntityType::class, [
                // 'class' => Game::class,
                // 'choice_label' => 'title',
                // 'label' => 'Thème',
                // 'help' => 'Sélectionnez le thème que vous souhaitez',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Team::class,
        ]);
    }
}
