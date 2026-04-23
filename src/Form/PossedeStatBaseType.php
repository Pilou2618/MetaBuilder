<?php

namespace App\Form;

use App\Entity\Personnage;
use App\Entity\PossedeStatBase;
use App\Entity\Statistique;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PossedeStatBaseType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('ValeurBase')
            ->add('CroissanceParNiveau')
            ->add('IdPersonnage', EntityType::class, [
                'class' => Personnage::class,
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
            'data_class' => PossedeStatBase::class,
        ]);
    }
}
