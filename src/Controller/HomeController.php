<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\UX\Chartjs\Builder\ChartBuilderInterface;
use Symfony\UX\Chartjs\Model\Chart;
use App\Repository\ClientRepository;
use App\Repository\CommandeLigneRepository;
use App\Repository\ActiviteRepository;
use App\Repository\CommandeRepository;
use App\Repository\MouvementStockRepository;
use App\Repository\TacheRepository;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(Request                  $request,
                          ChartBuilderInterface    $chartBuilder,
                          ClientRepository         $clientRepository,
                          CommandeLigneRepository  $commandeLigneRepository,
                          ActiviteRepository       $activiteRepository,
                          CommandeRepository       $commandeRepository,
                          MouvementStockRepository $mouvementStockRepository,
                          TacheRepository          $tacheRepository): Response
    {
        #Find the login user
        $user = $this->getUser();

        #Find every client and prospect
        $clients = $clientRepository->findAll();
        $clients_prospect = count($clientRepository->findByEtat('prospect'));
        $clients_number = count($clients) - $clients_prospect;

        #Find total selling
        $total = $commandeLigneRepository->getTotal();

        #Find last 4 activities of the login user
        $activites = $activiteRepository->getActiviteByUserId($user->getId());
        $activites = array_slice($activites, 0, 4);

        #Get all data for the selling chart
        $date = new \DateTimeImmutable();
        $labels = [$date];
        for ($i = 0; $i < 6; $i++) {
            $date = $date->modify("-1 days");
            array_push($labels, $date);
        }
        $labels = array_reverse($labels);

        $data = [];
        $dataCommande = [];
        foreach ($labels as $label) {
            $commandes = $commandeRepository->getCommandeByDate($label);
            $numberCommande = count($commandes);
            $totalByDay = 0;
            foreach ($commandes as $commande) {
                $totalByDay += $commandeLigneRepository->getTotalByCommandeId($commande->getId());
            }
            array_push($data, $totalByDay);
            array_push($dataCommande, $numberCommande);
        }

        for ($i = 0; $i < 7; $i++) {
            $labels[$i] = $labels[$i]->format('d/m');
        }

        $sellingChart = $chartBuilder->createChart(Chart::TYPE_LINE);
        $sellingChart->setData([
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Total des Ventes',
                    'backgroundColor' => 'rgb(138, 133, 217)',
                    'borderColor' => 'rgb(165, 157, 217)',
                    'data' => $data,
                    'tension' => 0.4,
                ],
                [
                    'label' => 'Nombre de Commande',
                    'backgroundColor' => 'rgb(109, 200, 145)',
                    'borderColor' => 'rgb(109, 237, 145)',
                    'data' => $dataCommande,
                    'tension' => 0.4,
                ]
            ],
        ]);
        $sellingChart->setOptions(['maintainAspectRatio' => false]);

        $panenierMoignienData = [];
        for ($i = 0; $i < 7; $i++) {
            if ($dataCommande[$i] != 0) {
                array_push($panenierMoignienData, ($data[$i] / $dataCommande[$i]));
            } else {
                array_push($panenierMoignienData, 0);
            }
        }
        $panenierMoignienChart = $chartBuilder->createChart(Chart::TYPE_LINE);
        $panenierMoignienChart->setData([
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Panier Moyen',
                    'backgroundColor' => 'rgb(109, 200, 145)',
                    'borderColor' => 'rgb(109, 237, 145)',
                    'data' => $panenierMoignienData,
                    'tension' => 0.4,
                ],
            ],
        ]);
        $panenierMoignienChart->setOptions(['maintainAspectRatio' => false]);

        $stock = $mouvementStockRepository->getTotauxParTypeSemaine();
        $currentWeek = (int)(new \DateTimeImmutable())->format('W');

        $semaines = [];
        for ($i = 8; $i >= 0; $i--) {
            $semaines[] = $currentWeek - $i;
        }

        $entrees = array_fill_keys($semaines, 0);
        $sorties = array_fill_keys($semaines, 0);

        foreach ($stock as $mouvement) {
            if (isset($entrees[$mouvement['semaine']])) {
                if ($mouvement['type'] === 'entree') {
                    $entrees[$mouvement['semaine']] = (int)$mouvement['total'];
                } else {
                    $sorties[$mouvement['semaine']] = (int)$mouvement['total'];
                }
            }
        }

        $stockChart = $chartBuilder->createChart(Chart::TYPE_BAR);
        $stockChart->setData([
            'labels' => array_map(fn($s) => 'S' . $s, $semaines),
            'datasets' => [
                [
                    'label' => 'Entrées',
                    'backgroundColor' => 'rgb(75, 192, 100)',
                    'data' => array_values($entrees),
                ],
                [
                    'label' => 'Sorties',
                    'backgroundColor' => 'rgb(255, 99, 132)',
                    'data' => array_values($sorties),
                ],
            ],
        ]);
        $stockChart->setOptions(['maintainAspectRatio' => false]);

        #Taches
        $dateStr = $request->query->get('date', (new \DateTimeImmutable())->format('Y-m-d'));
        $dateTache = new \DateTimeImmutable($dateStr);
        $taches = $tacheRepository->findByUserAndDate($user->getId(), $dateTache);
        $prevDate = $dateTache->modify('-1 day')->format('Y-m-d');
        $nextDate = $dateTache->modify('+1 day')->format('Y-m-d');

        $recentProspects = $clientRepository->findRecentProspects();

        return $this->render('home/index.html.twig', [
            'controller_name' => 'HomeController',
            'clients_number' => $clients_number,
            'clients_prospect' => $clients_prospect,
            'total' => $total,
            'activites' => $activites,
            'sellingChart' => $sellingChart,
            'panenierMoignienChart' => $panenierMoignienChart,
            'stockChart' => $stockChart,
            'taches' => $taches,
            'dateTache' => $dateTache,
            'prevDate' => $prevDate,
            'nextDate' => $nextDate,
            'recentProspects' => $recentProspects,
        ]);
    }

    #[Route('/tache/toggle/{id}', name: 'app_tache_toggle', methods: ['POST'])]
    public function toggleTache(int $id, TacheRepository $tacheRepository, \Doctrine\ORM\EntityManagerInterface $em): Response
    {
        $tache = $tacheRepository->find($id);
        $tache->setEstFaite(!$tache->isEstFaite());
        $em->flush();
        return $this->json(['estFaite' => $tache->isEstFaite()]);
    }

    #[Route('/taches/jour', name: 'app_taches_jour')]
    public function tachesParJour(Request $request, TacheRepository $tacheRepository): Response
    {
        $user = $this->getUser();
        $dateStr = $request->query->get('date', (new \DateTimeImmutable())->format('Y-m-d'));
        $dateTache = new \DateTimeImmutable($dateStr);
        $taches = $tacheRepository->findByUserAndDate($user->getId(), $dateTache);
        $prevDate = $dateTache->modify('-1 day')->format('Y-m-d');
        $nextDate = $dateTache->modify('+1 day')->format('Y-m-d');

        return $this->render('home/_taches.html.twig', [
            'taches' => $taches,
            'dateTache' => $dateTache,
            'prevDate' => $prevDate,
            'nextDate' => $nextDate,
        ]);
    }
}
