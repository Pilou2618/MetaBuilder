<?php

namespace App\Form;

use App\Entity\ArbreRune;
use App\Entity\Build;
use App\Entity\SetRune;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SetRuneType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('NbArbre')
            ->add('IdBuild', EntityType::class, [
                'class' => Build::class,
                'choice_label' => 'id',
            ])
            ->add('IdArbre', EntityType::class, [
                'class' => ArbreRune::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => SetRune::class,
        ]);
    }
}
