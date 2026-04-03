<?php
namespace App\Repository;
use App\Entity\Client;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Client>
 */
class ClientRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Client::class);
    }

    public function findRecentProspects(int $limit = 3): array
    {
        return $this->createQueryBuilder('c')
            ->join('c.etat', 'e')
            ->where('e.etat = :etat')
            ->setParameter('etat', 'prospect')
            ->orderBy('c.id', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function findByEtat(string $etat): array
    {
        return $this->createQueryBuilder('c')
            ->join('c.etat', 'e')
            ->where('e.etat = :etat')
            ->setParameter('etat', $etat)
            ->getQuery()
            ->getResult();
    }

    public function findSansProspects(): array
    {
        return $this->createQueryBuilder('c')
            ->join('c.etat', 'e')
            ->where('e.etat != :etat')
            ->setParameter('etat', 'prospect')
            ->getQuery()
            ->getResult();
    }

    public function findProspects(): array
    {
        return $this->createQueryBuilder('c')
            ->join('c.etat', 'e')
            ->where('e.etat = :etat')
            ->setParameter('etat', 'prospect')
            ->getQuery()
            ->getResult();
    }

    public function findWithFilters(array $filters = [], $user = null): array
    {
        $qb = $this->createQueryBuilder('c')
            ->join('c.etat', 'e')
            ->where('e.etat != :prospect')
            ->setParameter('prospect', 'prospect');

        if ($user) {
            $qb->andWhere('c.user = :user')
               ->setParameter('user', $user);
        }

        if (!empty($filters['search'])) {
            $qb->andWhere(
                $qb->expr()->orX(
                    $qb->expr()->like('c.firstname', ':search'),
                    $qb->expr()->like('c.lastname', ':search'),
                    $qb->expr()->like('c.email', ':search'),
                    $qb->expr()->like('c.entreprise', ':search')
                )
            )->setParameter('search', '%' . $filters['search'] . '%');
        }

        if (!empty($filters['etat'])) {
            $qb->andWhere('e.etat = :etat')
               ->setParameter('etat', $filters['etat']);
        }

        if (!empty($filters['entreprise'])) {
            $qb->andWhere('c.entreprise = :entreprise')
               ->setParameter('entreprise', $filters['entreprise']);
        }

        return $qb->getQuery()->getResult();
    }

    public function findDistinctEtats($user = null): array
    {
        $qb = $this->createQueryBuilder('c')
            ->select('DISTINCT e.etat')
            ->join('c.etat', 'e')
            ->where('e.etat != :prospect')
            ->setParameter('prospect', 'prospect');

        if ($user) {
            $qb->andWhere('c.user = :user')
               ->setParameter('user', $user);
        }

        return $qb->getQuery()->getSingleColumnResult();
    }

    public function findDistinctEntreprises($user = null): array
    {
        $qb = $this->createQueryBuilder('c')
            ->select('DISTINCT c.entreprise')
            ->join('c.etat', 'e')
            ->where('e.etat != :prospect')
            ->andWhere('c.entreprise IS NOT NULL')
            ->setParameter('prospect', 'prospect')
            ->orderBy('c.entreprise', 'ASC');

        if ($user) {
            $qb->andWhere('c.user = :user')
               ->setParameter('user', $user);
        }

        return $qb->getQuery()->getSingleColumnResult();
    }

    public function findProspectsWithFilters(array $filters = [], $user = null): array
    {
        $qb = $this->createQueryBuilder('c')
            ->join('c.etat', 'e')
            ->where('e.etat = :prospect')
            ->setParameter('prospect', 'prospect');

        if ($user) {
            $qb->andWhere('c.user = :user')
               ->setParameter('user', $user);
        }

        if (!empty($filters['search'])) {
            $qb->andWhere(
                $qb->expr()->orX(
                    $qb->expr()->like('c.firstname', ':search'),
                    $qb->expr()->like('c.lastname', ':search'),
                    $qb->expr()->like('c.email', ':search'),
                    $qb->expr()->like('c.entreprise', ':search')
                )
            )->setParameter('search', '%' . $filters['search'] . '%');
        }

        if (!empty($filters['entreprise'])) {
            $qb->andWhere('c.entreprise = :entreprise')
               ->setParameter('entreprise', $filters['entreprise']);
        }

        return $qb->getQuery()->getResult();
    }

    public function findDistinctEntreprisesProspects($user = null): array
    {
        $qb = $this->createQueryBuilder('c')
            ->select('DISTINCT c.entreprise')
            ->join('c.etat', 'e')
            ->where('e.etat = :prospect')
            ->andWhere('c.entreprise IS NOT NULL')
            ->setParameter('prospect', 'prospect')
            ->orderBy('c.entreprise', 'ASC');

        if ($user) {
            $qb->andWhere('c.user = :user')
               ->setParameter('user', $user);
        }

        return $qb->getQuery()->getSingleColumnResult();
    }
}