<?php
declare(strict_types=1);
namespace App\Form;
use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
final class StudentType extends AbstractType {
 public function buildForm(FormBuilderInterface $builder,array $options):void {$builder->add('fullName',TextType::class,['label'=>'ФИО'])->add('email',EmailType::class,['label'=>'Email РУДН'])->add('studentGroup',TextType::class,['label'=>'Учебная группа','required'=>false]);}
 public function configureOptions(OptionsResolver $resolver):void {$resolver->setDefaults(['data_class'=>User::class,'csrf_protection'=>true]);}
}
