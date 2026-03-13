<?php

namespace App\Form;

use App\Entity\Game;
use App\Entity\Setting;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class GameType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', null, [
                'label' => 'Titre',
            ])
            ->add('welcome_message', null, [
                'label' => 'Message de bienvenue',
            ])
            ->add('welcome_image', null, [
                'label' => 'Image de bienvenue',
            ])
            ->add('setting', EntityType::class, [
                'class' => Setting::class,
                'choice_label' => 'id',
                'multiple' => true,
                'label' => 'Paramètres',
            ])
            ->add('user', EntityType::class, [
                'class' => User::class,
                'choice_label' => 'id',
                'multiple' => true,
                'label' => 'Utilisateurs',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Game::class,
        ]);
    }
}
