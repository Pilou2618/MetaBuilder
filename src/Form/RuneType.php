<?php

namespace App\Form;

use App\Entity\ArbreRune;
use App\Entity\Rune;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class RuneType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('NomRune')
            ->add('Description')
            ->add('LineImage')
            ->add('Palier')
            ->add('IdArbre', EntityType::class, [
                'class' => ArbreRune::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Rune::class,
        ]);
    }
}
