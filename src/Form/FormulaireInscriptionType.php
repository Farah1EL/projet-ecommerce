<?php

namespace App\Form;

use App\Entity\Client;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\IsTrue;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class FormulaireInscriptionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('courriel', EmailType::class, [
                'attr' => ['class' => 'form-control', 'placeholder' => 'Entrez votre email'],
                'label' => 'Adresse email',
            ])
            ->add('accepterConditions', CheckboxType::class, [
                'mapped' => false,
                'label' => 'J accepte les conditions',
                'constraints' => [new IsTrue(message: 'Vous devez accepter les conditions.')],
            ])
            ->add('motDePasseClair', RepeatedType::class, [
                'type' => PasswordType::class,
                'mapped' => false,
                'first_options' => [
                    'label' => 'Mot de passe',
                    'attr' => ['class' => 'form-control', 'placeholder' => 'Creez un mot de passe'],
                    'constraints' => [
                        new NotBlank(message: 'Veuillez saisir un mot de passe'),
                        new Length(min: 6, minMessage: 'Le mot de passe doit contenir au moins {{ limit }} caracteres', max: 4096),
                    ],
                ],
                'second_options' => [
                    'label' => 'Confirmer le mot de passe',
                    'attr' => ['class' => 'form-control', 'placeholder' => 'Confirmez le mot de passe'],
                ],
                'invalid_message' => 'Les mots de passe doivent etre identiques.',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Client::class]);
    }
}
