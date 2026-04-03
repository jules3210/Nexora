<?php

namespace App\Controller;

use App\Entity\Activite;
use App\Form\ActiviteType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\ClientRepository;

final class ActiviteController extends AbstractController
{
    #[Route('/activite/ajouter/{clientId}', name: 'app_activite_ajouter')]
    public function ajouter(int $clientId, Request $request, EntityManagerInterface $em, ClientRepository $clientRepository): Response
    {
        $client = $clientRepository->find($clientId);
        $activite = new Activite();
        $activite->setClient($client);

        $form = $this->createForm(ActiviteType::class, $activite);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($activite);
            $em->flush();
            return $this->redirectToRoute('app_home');
        }

        return $this->render('activite/index.html.twig', [
            'form' => $form,
        ]);
    }
}
