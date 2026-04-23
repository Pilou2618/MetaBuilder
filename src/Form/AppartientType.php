<?php

namespace App\Form;

use App\Entity\Appartient;
use App\Entity\Build;
use App\Entity\Item;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AppartientType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('idItem', EntityType::class, [
                'class' => Item::class,
                'choice_label' => 'id',
            ])
            ->add('IdBuild', EntityType::class, [
                'class' => Build::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Appartient::class,
        ]);
    }
}
