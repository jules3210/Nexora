<?php
namespace App\Controller;
use App\Repository\ClientRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProspectsController extends AbstractController
{
    #[Route('/prospects', name: 'app_prospects')]
    public function index(ClientRepository $clientRepository, Request $request): Response
    {
        $user = $this->getUser();

        $filters = [
            'search'     => $request->query->get('search', ''),
            'entreprise' => $request->query->get('entreprise', ''),
        ];

        $prospects   = $clientRepository->findProspectsWithFilters($filters, $user);
        $entreprises = $clientRepository->findDistinctEntreprisesProspects($user);

        return $this->render('prospects/index.html.twig', [
            'prospects'   => $prospects,
            'filters'     => $filters,
            'entreprises' => $entreprises,
        ]);
    }
}