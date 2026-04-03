<?php

namespace App\Repository;

use App\Entity\CommandeLigne;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<CommandeLigne>
 */
class CommandeLigneRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CommandeLigne::class);
    }

    public function getTotal(): float
    {
        return $this->createQueryBuilder('c')
            ->join('c.produit','p')
            ->select('SUM(p.prix * c.quantite)')
            ->getQuery()
            ->getSingleScalarResult();
    }
    public function getTotalByCommandeId(int $id): float
    {
        return $this->createQueryBuilder('c')
            ->join('c.produit','p')
            ->select('SUM(p.prix * c.quantite)')
            ->where("c.commande = :id")
            ->setParameter('id',$id)
            ->getQuery()
            ->getSingleScalarResult();
    }

}
