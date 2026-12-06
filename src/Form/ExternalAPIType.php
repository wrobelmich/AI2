<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Range;

class ExternalAPIType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('latitude', NumberType::class, [
                'label' => 'Szerokość geograficzna',
                'scale' => 6,
                'html5' => true,
                'attr' => ['min' => -90, 'max' => 90, 'step' => 'any'],
                'constraints' => [new NotBlank(), new Range(min: -90, max: 90)],
            ])
            ->add('longitude', NumberType::class, [
                'label' => 'Długość geograficzna',
                'scale' => 6,
                'html5' => true,
                'attr' => ['min' => -180, 'max' => 180, 'step' => 'any'],
                'constraints' => [new NotBlank(), new Range(min: -180, max: 180)],
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'Pobierz prognozę',
            ])
        ;
    }
}

