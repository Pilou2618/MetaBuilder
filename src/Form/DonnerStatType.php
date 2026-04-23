<?php

namespace App\Form;

use App\Entity\DonnerStat;
use App\Entity\Item;
use App\Entity\Statistique;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DonnerStatType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Valeur')
            ->add('IdItem', EntityType::class, [
                'class' => Item::class,
                'choice_label' => 'id',
            ])
            ->add('IdStat', EntityType::class, [
                'class' => Statistique::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => DonnerStat::class,
        ]);
    }
}
