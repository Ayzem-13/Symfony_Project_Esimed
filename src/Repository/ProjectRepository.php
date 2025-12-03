<?php

namespace App\Repository;

use App\Entity\Project;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Project>
 */
class ProjectRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Project::class);
    }

    /**
     * Find all projects where the user is involved (responsible, milestone responsible, or task responsible).
     * Eager load all related entities to avoid N+1 queries.
     *
     * @return Project[]
     */
    public function findProjectsForUser(User $user): array
    {
        return $this->createQueryBuilder('p')
            ->distinct()
            ->leftJoin('p.milestones', 'm')
            ->addSelect('m')
            ->leftJoin('m.tasks', 't')
            ->addSelect('t')
            ->leftJoin('p.requirements', 'r')
            ->addSelect('r')
            ->where('p.responsible = :user')
            ->orWhere('m.responsible = :user')
            ->orWhere('t.responsible = :user')
            ->setParameter('user', $user)
            ->getQuery()
            ->getResult();
    }
}
