<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\RegistrationFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Uid\Uuid;

final class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_register')]
    public function register(Request $request, UserPasswordHasherInterface $passwordHasher, EntityManagerInterface $em): Response
    {
        $user = new User();
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // hash the plain password
            $plain = $form->get('plainPassword')->getData();
            $hashed = $passwordHasher->hashPassword($user, $plain);
            $user->setPassword($hashed);

            // set defaults
            $user->setRoles(['ROLE_USER']);
            $user->setEmail($user->getEmail());
            $user->setFirstName($user->getFirstName());
            $user->setLastName($user->getLastName());

            // set id and creation date
            $reflection = new \ReflectionClass($user);
            if (method_exists($user, 'getUserIdentifier')) {
                // ensure User_id exists - use UUID v4
                $idProp = $reflection->getProperty('User_id');
                $idProp->setAccessible(true);
                $idProp->setValue($user, Uuid::v4()->toRfc4122());
            }

            // set creation date if property exists
            if ($reflection->hasProperty('CreationDate')) {
                $prop = $reflection->getProperty('CreationDate');
                $prop->setAccessible(true);
                $prop->setValue($user, new \DateTime());
            }

            // persist safely with Doctrine (prevents SQL injection)
            $em->persist($user);
            $em->flush();

            return $this->redirectToRoute('app_login');
        }

        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form->createView(),
        ]);
    }
}
