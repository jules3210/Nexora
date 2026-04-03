<?php

namespace App\Repository;

use App\Entity\Activite;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Activite>
 */
class ActiviteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Activite::class);
    }
    public function getActiviteByUserId(int $id) : array
    {
        return $this->createQueryBuilder('a')
            ->join('a.client' , 'c')
            ->join('c.user','u')
            ->where('u.id = :id')
            ->setParameter('id', $id)
            ->orderBy('a.id','DESC')
            ->getQuery()
            ->getResult();
    }
}
