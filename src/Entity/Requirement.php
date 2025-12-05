<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Link;
use App\Repository\RequirementRepository;
use App\Enum\RequirementType;
use App\Enum\RequirementCategory;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Uid\Uuid;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Bridge\Doctrine\IdGenerator\UuidGenerator;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: RequirementRepository::class)]
#[ApiResource(
    operations: [
        new Get(),
    ],
    normalizationContext: ['groups' => ['requirement:read']],
)]

#[ApiResource(
    uriTemplate: '/projects/{projectId}/requirements',
    operations: [
        new GetCollection(),
    ],
    uriVariables: [
        'projectId' => new Link(fromProperty: 'requirements', fromClass: Project::class),
    ],
    normalizationContext: ['groups' => ['requirement:read']],
)]
class Requirement
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME, unique: true)]
    #[ORM\GeneratedValue(strategy: 'CUSTOM')]
    #[ORM\CustomIdGenerator(class: UuidGenerator::class)]
    #[Groups(['requirement:read'])]
    private ?Uuid $id = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Groups(['requirement:read'])]
    private ?string $description = null;

    #[ORM\Column(type: 'string', enumType: RequirementType::class)]
    #[Groups(['requirement:read'])]
    private ?RequirementType $type = null;

    #[ORM\Column(type: 'string', enumType: RequirementCategory::class, nullable: true)]
    #[Groups(['requirement:read'])]
    private ?RequirementCategory $category = null;

    #[ORM\Column]
    #[Groups(['requirement:read'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column]
    #[Groups(['requirement:read'])]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\ManyToOne(inversedBy: 'requirements')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Project $project = null;

    /**
     * @var Collection<int, Task>
     */
    #[ORM\ManyToMany(targetEntity: Task::class, mappedBy: 'requirements')]
    private Collection $tasks;

    public function __construct()
    {
        $this->tasks = new ArrayCollection();
    }

    public function getId(): ?Uuid
    {
        return $this->id;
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

    public function getType(): ?RequirementType
    {
        return $this->type;
    }

    public function setType(RequirementType $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getCategory(): ?RequirementCategory
    {
        return $this->category;
    }

    public function setCategory(?RequirementCategory $category): static
    {
        $this->category = $category;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;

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
            $task->addRequirement($this);
        }

        return $this;
    }

    public function removeTask(Task $task): static
    {
        if ($this->tasks->removeElement($task)) {
            $task->removeRequirement($this);
        }

        return $this;
    }

    /**
     * Validates that category is only set for non-functional requirements
     */
    #[Assert\Callback]
    public function validateCategoryForType(ExecutionContextInterface $context): void
    {
        if ($this->type === RequirementType::FUNCTIONAL && $this->category !== null) {
            $context->buildViolation('Category cannot be set for functional requirements.')
                ->atPath('category')
                ->addViolation();
        }

        if ($this->type === RequirementType::NON_FUNCTIONAL && $this->category === null) {
            $context->buildViolation('Category is required for non-functional requirements.')
                ->atPath('category')
                ->addViolation();
        }
    }
}
