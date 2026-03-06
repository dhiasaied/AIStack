<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\User;

class SecurityController extends AbstractController
{
    #[Route('/connexion', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // If user is already logged in, redirect to home page
        if ($this->getUser()) {
            return $this->redirectToRoute('app_home');
        }

        // Get login error if any
        $error = $authenticationUtils->getLastAuthenticationError();
        // Last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/connexion.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route('/deconnexion', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }

    #[Route('/inscription', name: 'app_register')]
    public function register(Request $request, UserPasswordHasherInterface $passwordHasher, EntityManagerInterface $entityManager): Response
    {
        // If user is already logged in, redirect to home page
        if ($this->getUser()) {
            return $this->redirectToRoute('app_home');
        }

        if ($request->isMethod('POST')) {
            $email = $request->request->get('email');
            $password = $request->request->get('password');
            $confirmPassword = $request->request->get('confirm_password');
            $firstName = $request->request->get('first_name');
            $lastName = $request->request->get('last_name');

            // Basic validation
            $errors = [];
            
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Please enter a valid email address.';
            }
            
            if (empty($password) || strlen($password) < 6) {
                $errors[] = 'The password must contain at least 6 characters.';
            }
            
            if ($password !== $confirmPassword) {
                $errors[] = 'Passwords do not match.';
            }

            if (empty($errors)) {
                // Check if user already exists
                $existingUser = $entityManager->getRepository(User::class)->findOneBy(['email' => $email]);
                
                if ($existingUser) {
                    $errors[] = 'An account with this email already exists.';
                } else {
                    // Create a new user
                    $user = new User();
                    $user->setEmail($email);
                    $user->setPassword($passwordHasher->hashPassword($user, $password));
                    if ($firstName) {
                        $user->setFirstName($firstName);
                    }
                    if ($lastName) {
                        $user->setLastName($lastName);
                    }
                    
                    $entityManager->persist($user);
                    $entityManager->flush();

                    $this->addFlash('success', 'Your account has been created successfully! You can now log in.');
                    return $this->redirectToRoute('app_login');
                }
            }

            return $this->render('security/register.html.twig', [
                'errors' => $errors,
                'email' => $email,
                'first_name' => $firstName,
                'last_name' => $lastName,
            ]);
        }

        return $this->render('security/register.html.twig');
    }

    #[Route('/mot-de-passe-oublie', name: 'app_forget_password')]
    public function forgetPassword(Request $request, EntityManagerInterface $entityManager): Response
    {
        if ($request->isMethod('POST')) {
            $email = $request->request->get('email');
            
            $errors = [];
            $success = false;

            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Please enter a valid email address.';
            } else {
                $user = $entityManager->getRepository(User::class)->findOneBy(['email' => $email]);
                
                if (!$user) {
                    // For security reasons, we don't reveal if the email exists
                    $success = true;
                } else {
                    // Here you should generate a reset token and send an email
                    // For now, we just simulate success
                    $success = true;
                }
            }

            if ($success && empty($errors)) {
                $this->addFlash('success', 'If an account exists with this email, a reset link has been sent to you.');
                return $this->redirectToRoute('app_login');
            }

            return $this->render('security/forget_password.html.twig', [
                'errors' => $errors,
                'email' => $email,
            ]);
        }

        return $this->render('security/forget_password.html.twig');
    }
}
