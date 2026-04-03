<?php

namespace App\Controller;

use App\Entity\Role;
use App\Entity\User;
use App\Form\UserType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

#[Route('/employee')]
class EmployeeController extends AbstractController
{
    private const ROLE_EMPLOYEE_ID = 2;

    #[Route('/new', name: 'app_employee_new', methods: ['GET', 'POST'])]
    public function new(
        Request      $request,
        RequestStack $requestStack,
    ): Response {
        $user = new User();
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $this->generateSecurePassword();

            $requestStack->getSession()->set('pending_employee', [
                'firstname' => $user->getFirstname(),
                'lastname'  => $user->getLastname(),
                'email'     => $user->getEmail(),
                'password'  => $plainPassword,
            ]);

            return $this->redirectToRoute('app_employee_confirm');
        }

        return $this->render('employee/créa-employé.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/confirm', name: 'app_employee_confirm', methods: ['GET', 'POST'])]
    public function confirm(
        Request                     $request,
        RequestStack                $requestStack,
        UserPasswordHasherInterface $passwordHasher,
        EntityManagerInterface      $entityManager,
        MailerInterface             $mailer,
    ): Response {
        $session = $requestStack->getSession();
        $pending = $session->get('pending_employee');

        if (!$pending) {
            $this->addFlash('warning', 'Session expirée, veuillez remplir le formulaire à nouveau.');
            return $this->redirectToRoute('app_employee_new');
        }

        if ($request->isMethod('POST')) {

            if ($request->request->get('action') === 'cancel') {
                return $this->redirectToRoute('app_employee_new');
            }

            if ($request->request->get('action') === 'validate') {

                $role = $entityManager->getRepository(Role::class)
                    ->find(self::ROLE_EMPLOYEE_ID);

                if (!$role) {
                    $this->addFlash('danger', 'Le rôle employé (id=' . self::ROLE_EMPLOYEE_ID . ') est introuvable en base de données.');
                    return $this->redirectToRoute('app_employee_new');
                }

                $user = new User();
                $user->setFirstname($pending['firstname']);
                $user->setLastname($pending['lastname']);
                $user->setEmail($pending['email']);
                $user->setIsActive(true);
                $user->setRole($role);
                $user->setPassword(
                    $passwordHasher->hashPassword($user, $pending['password'])
                );

                $entityManager->persist($user);
                $entityManager->flush();

                $email = (new TemplatedEmail())
                    ->from('Nexora@123.fr')
                    ->to($pending['email'])
                    ->subject('Votre compte Nexora a été créé')
                    ->htmlTemplate('email/employee_created.html.twig')
                    ->context([
                        'firstname' => $pending['firstname'],
                        'lastname'  => $pending['lastname'],
                        'userEmail' => $pending['email'],
                        'password'  => $pending['password'],
                        'crm_url'   => $this->generateUrl(
                            'app_login', [],
                            UrlGeneratorInterface::ABSOLUTE_URL
                        ),
                    ]);

                $mailer->send($email);

                $session->remove('pending_employee');

                $this->addFlash('success', sprintf(
                    'Le compte de %s %s a été créé et ses identifiants lui ont été envoyés par e-mail.',
                    $pending['firstname'],
                    $pending['lastname']
                ));

                return $this->redirectToRoute('app_home');
            }
        }

        return $this->render('employee/confirm.html.twig', [
            'pending' => $pending,
        ]);
    }

    private function generateSecurePassword(int $length = 12): string
    {
        $upper   = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
        $lower   = 'abcdefghjkmnpqrstuvwxyz';
        $digits  = '23456789';
        $special = '!@#$%&*-_=+?';

        $chars = [
            $upper  [random_int(0, strlen($upper)   - 1)],
            $lower  [random_int(0, strlen($lower)   - 1)],
            $digits [random_int(0, strlen($digits)  - 1)],
            $special[random_int(0, strlen($special) - 1)],
        ];

        $all = $upper . $lower . $digits . $special;
        for ($i = 4; $i < $length; $i++) {
            $chars[] = $all[random_int(0, strlen($all) - 1)];
        }

        shuffle($chars);
        return implode('', $chars);
    }
}
