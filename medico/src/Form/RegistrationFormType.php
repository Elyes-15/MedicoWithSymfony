<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email')
            ->add('nom', TextType::class)
            ->add('prenom', TextType::class)
            ->add('ssn', TextType::class, [
                'label' => 'SSN (15 caractères)'
            ])

            // GENRE : radio, un seul choix
            ->add('genre', ChoiceType::class, [
                'label' => 'Genre',
                'choices' => [
                    'Homme' => 'M',
                    'Femme' => 'F'
                ],
                'expanded' => true,
                'multiple' => false,
            ])

            // ROLES : DOIT rester multiple=true car User::roles est un array
            // MAIS on forcera un seul choix côté front (JS)
            ->add('roles', ChoiceType::class, [
                'label' => 'S\'inscrire en tant que :',
                'choices' => [
                    'Administrateur' => 'ROLE_ADMIN',
                    'Médecin' => 'ROLE_MED',
                    'Patient' => 'ROLE_PATIENT',
                ],
                'expanded' => true,   // cases à cocher
                'multiple' => true,   // OBLIGATOIRE car propriété = array
            ])

            ->add('plainPassword', PasswordType::class, [
                'mapped' => false,
                'attr' => ['autocomplete' => 'new-password'],
                'constraints' => [
                    new NotBlank(message: 'Entrez un mot de passe'),
                    new Length(min: 6, max: 4096),
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
