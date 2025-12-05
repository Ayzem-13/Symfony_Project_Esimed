<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Link;
use App\Repository\MilestoneRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Uid\Uuid;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Bridge\Doctrine\IdGenerator\UuidGenerator;

#[ORM\Entity(repositoryClass: MilestoneRepository::class)]
#[ApiResource(
    operations: [
        new Get(),
    ],
    normalizationContext: ['groups' => ['milestone:read']],
)]
#[ApiResource(
    uriTemplate: '/projects/{projectId}/milestones',
    operations: [
        new GetCollection(),
    ],
    uriVariables: [
        'projectId' => new Link(fromProperty: 'milestones', fromClass: Project::class),
    ],
    normalizationContext: ['groups' => ['milestone:read']],
)]
class Milestone
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME, unique: true)]
    #[ORM\GeneratedValue(strategy: 'CUSTOM')]
    #[ORM\CustomIdGenerator(class: UuidGenerator::class)]
    #[Groups(['milestone:read'])]
    private ?Uuid $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['milestone:read'])]
    private ?string $label = null;

    #[ORM\Column]
    #[Groups(['milestone:read'])]
    private ?\DateTimeImmutable $plannedDeliveryDate = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['milestone:read'])]
    private ?\DateTimeImmutable $actualDeliveryDate = null;

    #[ORM\ManyToOne(inversedBy: 'milestones')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Project $project = null;

    #[ORM\ManyToOne(inversedBy: 'milestones')]
    #[ORM\JoinColumn(nullable: true)]
    #[Groups(['milestone:read'])]
    private ?User $responsible = null;

    /**
     * @var Collection<int, Task>
     */
    #[ORM\OneToMany(targetEntity: Task::class, mappedBy: 'milestone', cascade: ['remove'], orphanRemoval: true)]
    private Collection $tasks;

    public function __construct()
    {
        $this->tasks = new ArrayCollection();
    }

    public function getId(): ?Uuid
    {
        return $this->id;
    }

    public function getLabel(): ?string
    {
        return $this->label;
    }

    public function setLabel(string $label): static
    {
        $this->label = $label;

        return $this;
    }

    public function getPlannedDeliveryDate(): ?\DateTimeImmutable
    {
        return $this->plannedDeliveryDate;
    }

    public function setPlannedDeliveryDate(\DateTimeImmutable $plannedDeliveryDate): static
    {
        $this->plannedDeliveryDate = $plannedDeliveryDate;

        return $this;
    }

    public function getActualDeliveryDate(): ?\DateTimeImmutable
    {
        return $this->actualDeliveryDate;
    }

    public function setActualDeliveryDate(?\DateTimeImmutable $actualDeliveryDate): static
    {
        $this->actualDeliveryDate = $actualDeliveryDate;

        return $this;
    }

    public function getProject(): ?Project
    {
        return $this->project;
    }

    public function setProject(?Project $project): static
    {
        $this->project = $project;

        return $this;
    }

    public function getResponsible(): ?User
    {
        return $this->responsible;
    }

    public function setResponsible(?User $responsible): static
    {
        $this->responsible = $responsible;

        return $this;
    }

    /**
     * @return Collection<int, Task>
     */
    public function getTasks(): Collection
    {
        return $this->tasks;
    }

    public function addTask(Task $task): static
    {
        if (!$this->tasks->contains($task)) {
            $this->tasks->add($task);
            $task->setMilestone($this);
        }

        return $this;
    }

    public function removeTask(Task $task): static
    {
        if ($this->tasks->removeElement($task)) {
            // set the owning side to null (unless already changed)
            if ($task->getMilestone() === $this) {
                $task->setMilestone(null);
            }
        }

        return $this;
    }
}
