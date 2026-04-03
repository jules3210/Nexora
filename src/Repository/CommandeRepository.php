<?php

namespace App\Repository;

use App\Entity\Commande;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use \DateTimeImmutable;

/**
 * @extends ServiceEntityRepository<Commande>
 */
class CommandeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Commande::class);
    }

    public function getCommandeByDate(DateTimeImmutable $date): array
    {
        return $this->createQueryBuilder('c')
            ->where("DATE(c.createdAt) = DATE(:date)")
            ->setParameter('date' , $date)
            ->getQuery()
            ->getResult();
    }
}
