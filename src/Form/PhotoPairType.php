<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;

class PhotoPairType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('image1', TextType::class, [
                'label' => '🖼️ Image A (Nom du fichier)',
                'help' => 'Ex: mon_image.jpg. L\'image doit être déposée dans public/images/enigmas/',
                'attr' => [
                    'class' => 'w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-blue-500',
                    'placeholder' => 'image_a.jpg'
                ]
            ])
            ->add('image2', TextType::class, [
                'label' => '🖼️ Image B (Nom du fichier)',
                'help' => 'Ex: image_generee.png',
                'attr' => [
                    'class' => 'w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-blue-500',
                    'placeholder' => 'image_b.jpg'
                ]
            ])
            ->add('correct', ChoiceType::class, [
                'label' => '✅ Laquelle est la VRAIE photo ?',
                'choices' => [
                    'L\'image A est la vraie' => 0,
                    'L\'image B est la vraie' => 1,
                ],
                'expanded' => true,
                'attr' => ['class' => 'flex gap-8 p-4 bg-green-50 rounded-lg border border-green-200 font-semibold text-green-800']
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
