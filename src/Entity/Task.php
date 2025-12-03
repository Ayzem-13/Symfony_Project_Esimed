<?php

namespace App\Entity;

use App\Enum\TaskStatus;
use App\Repository\TaskRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Bridge\Doctrine\IdGenerator\UuidGenerator;

#[ORM\Entity(repositoryClass: TaskRepository::class)]
class Task
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME, unique: true)]
    #[ORM\GeneratedValue(strategy: 'CUSTOM')]
    #[ORM\CustomIdGenerator(class: UuidGenerator::class)]
    private ?Uuid $id = null;

    #[ORM\Column(length: 255)]
    private ?string $label = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $description = null;

    #[ORM\Column]
    private ?int $workloadDays = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $plannedStartDate = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $actualStartDate = null;

    #[ORM\Column(length: 50, enumType: TaskStatus::class)]
    private ?TaskStatus $status = null;

    #[ORM\ManyToOne(inversedBy: 'tasks')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Milestone $milestone = null;

    #[ORM\ManyToOne(inversedBy: 'tasks')]
    #[ORM\JoinColumn(nullable: true)]
    private ?User $responsible = null;

    #[ORM\ManyToOne(targetEntity: self::class, inversedBy: 'nextTasks')]
    #[ORM\JoinColumn(onDelete: 'SET NULL')]
    private ?self $previousTask = null;

    /**
     * @var Collection<int, self>
     */
    #[ORM\OneToMany(targetEntity: self::class, mappedBy: 'previousTask')]
    private Collection $nextTasks;

    /**
     * @var Collection<int, Requirement>
     */
    #[ORM\ManyToMany(targetEntity: Requirement::class, inversedBy: 'tasks')]
    private Collection $requirements;

    public function __construct()
    {
        $this->nextTasks = new ArrayCollection();
        $this->requirements = new ArrayCollection();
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

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getWorkloadDays(): ?int
    {
        return $this->workloadDays;
    }

    public function setWorkloadDays(int $workloadDays): static
    {
        $this->workloadDays = $workloadDays;

        return $this;
    }

    public function getPlannedStartDate(): ?\DateTimeImmutable
    {
        return $this->plannedStartDate;
    }

    public function setPlannedStartDate(\DateTimeImmutable $plannedStartDate): static
    {
        $this->plannedStartDate = $plannedStartDate;

        return $this;
    }

    public function getActualStartDate(): ?\DateTimeImmutable
    {
        return $this->actualStartDate;
    }

    public function setActualStartDate(?\DateTimeImmutable $actualStartDate): static
    {
        $this->actualStartDate = $actualStartDate;

        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status?->value;
    }

    public function setStatus(string|TaskStatus $status): static
    {
        if (is_string($status)) {
            $status = TaskStatus::from($status);
        }

        $this->status = $status;

        // If status changes to in_progress and there is no actual start date, record it
        if ($status === TaskStatus::IN_PROGRESS && $this->actualStartDate === null) {
            $this->actualStartDate = new \DateTimeImmutable();
        }

        return $this;
    }

    public function getStatusEnum(): ?TaskStatus
    {
        return $this->status;
    }

    public function getMilestone(): ?Milestone
    {
        return $this->milestone;
    }

    public function setMilestone(?Milestone $milestone): static
    {
        $this->milestone = $milestone;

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

    public function getPreviousTask(): ?self
    {
        return $this->previousTask;
    }

    public function setPreviousTask(?self $previousTask): static
    {
        $this->previousTask = $previousTask;

        return $this;
    }

    /**
     * @return Collection<int, self>
     */
    public function getNextTasks(): Collection
    {
        return $this->nextTasks;
    }

    public function addNextTask(self $nextTask): static
    {
        if (!$this->nextTasks->contains($nextTask)) {
            $this->nextTasks->add($nextTask);
            $nextTask->setPreviousTask($this);
        }

        return $this;
    }

    public function removeNextTask(self $nextTask): static
    {
        if ($this->nextTasks->removeElement($nextTask)) {
            // set the owning side to null (unless already changed)
            if ($nextTask->getPreviousTask() === $this) {
                $nextTask->setPreviousTask(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Requirement>
     */
    public function getRequirements(): Collection
    {
        return $this->requirements;
    }

    public function addRequirement(Requirement $requirement): static
    {
        if (!$this->requirements->contains($requirement)) {
            $this->requirements->add($requirement);
        }

        return $this;
    }

    public function removeRequirement(Requirement $requirement): static
    {
        $this->requirements->removeElement($requirement);

        return $this;
    }
}
