<?php

namespace App\Repository;

use App\Entity\MouvementStock;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<MouvementStock>
 */
class MouvementStockRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MouvementStock::class);
    }
    public function getTotauxParTypeSemaine(): array
    {
        $now = new \DateTimeImmutable();
        $nineWeeksAgo = $now->modify('-9 weeks');

        return $this->createQueryBuilder('m')
            ->select('m.type, SUM(m.quantite) as total, WEEK(m.createdAt) as semaine')
            ->where('m.createdAt >= :date')
            ->setParameter('date', $nineWeeksAgo->format('Y-m-d H:i:s'))
            ->groupBy('semaine, m.type')
            ->orderBy('semaine', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
