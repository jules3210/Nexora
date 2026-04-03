<?php

namespace App\Controller;

use App\Entity\Client;
use App\Entity\Etat;
use App\Form\ClientType;
use App\Form\ClientEditType;
use App\Repository\ActiviteRepository;
use App\Repository\ClientRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ClientController extends AbstractController
{
    #[Route('/client', name: 'app_client')]
    public function index(ClientRepository $clientRepository, Request $request): Response
    {
        $user = $this->getUser();
        $filters = [
            'search'     => $request->query->get('search', ''),
            'etat'       => $request->query->get('etat', ''),
            'entreprise' => $request->query->get('entreprise', ''),
        ];
        $clients     = $clientRepository->findWithFilters($filters, $user);
        $etats       = $clientRepository->findDistinctEtats($user);
        $entreprises = $clientRepository->findDistinctEntreprises($user);
        return $this->render('client/index.html.twig', [
            'clients'     => $clients,
            'filters'     => $filters,
            'etats'       => $etats,
            'entreprises' => $entreprises,
        ]);
    }

    #[Route('/client/new', name: 'app_client_new', methods: ['GET', 'POST'])]
    public function new(Request $request, RequestStack $requestStack): Response
    {
        $client = new Client();
        $form   = $this->createForm(ClientType::class, $client);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $isActif = $form->get('isActif')->getData();
            $requestStack->getSession()->set('pending_client', [
                'firstname' => $client->getFirstname(),
                'lastname'  => $client->getLastname(),
                'email'     => $client->getEmail(),
                'phone'     => $client->getPhoneNumber(),
                'company'   => $client->getEntreprise(),
                'isActif'   => $isActif,
            ]);
            return $this->redirectToRoute('app_client_confirm');
        }

        return $this->render('client/créa-client.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/client/confirm', name: 'app_client_confirm', methods: ['GET', 'POST'])]
    public function confirm(Request $request, RequestStack $requestStack, EntityManagerInterface $entityManager): Response
    {
        $session = $requestStack->getSession();
        $pending = $session->get('pending_client');

        if (!$pending) {
            $this->addFlash('warning', 'Session expirée, veuillez remplir le formulaire à nouveau.');
            return $this->redirectToRoute('app_client_new');
        }

        if ($request->isMethod('POST')) {
            if ($request->request->get('action') === 'cancel') {
                return $this->redirectToRoute('app_client_new');
            }

            if ($request->request->get('action') === 'validate') {
                $etat = $entityManager->getRepository(Etat::class)->find($pending['isActif'] ? 1 : 2);

                if (!$etat) {
                    $this->addFlash('danger', 'L\'état est introuvable en base de données.');
                    return $this->redirectToRoute('app_client_new');
                }

                $client = new Client();
                $client->setFirstname($pending['firstname']);
                $client->setLastname($pending['lastname']);
                $client->setEmail($pending['email']);
                $client->setPhoneNumber($pending['phone']);
                $client->setEntreprise($pending['company']);
                $client->setEtat($etat);
                $client->setUser($this->getUser());

                $entityManager->persist($client);
                $entityManager->flush();

                $session->remove('pending_client');

                $this->addFlash('success', sprintf('Le client %s %s a été créé avec succès.', $pending['firstname'], $pending['lastname']));

                return $this->redirectToRoute('app_home');
            }
        }

        return $this->render('client/confirm-client.html.twig', [
            'pending' => $pending,
        ]);
    }

    #[Route('/client/{id<\d+>}', name: 'client_show')]
    public function showClient(Client $client, ActiviteRepository $activiteRepository): Response
    {
        $activites = $activiteRepository->findBy(['client' => $client], ['createdAt' => 'DESC']);

        return $this->render('client/showClient.html.twig', [
            'client' => $client,
            'activites' => $activites,
        ]);
    }

    #[Route('/client/{id<\d+>}/modifier', name: 'client_edit')]
    public function editClient(Client $client, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(ClientEditType::class, $client);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            return $this->redirectToRoute('client_show', ['id' => $client->getId()]);
        }

        return $this->render('client/editClient.html.twig', [
            'client' => $client,
            'form' => $form,
        ]);
    }
}
