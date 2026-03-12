<?php

namespace App\Entity;

use App\Repository\GameRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: GameRepository::class)]
class Game
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column(type: 'text')]
    private ?string $welcomeMsg = null;

    #[ORM\Column(length: 255)]
    private ?string $finalCode = null;

    #[ORM\Column]
    private bool $isStarted = false;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $startedAt = null;

    #[ORM\OneToMany(targetEntity: Enigma::class, mappedBy: 'game', cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['orderNum' => 'ASC'])]
    private Collection $enigmas;

    #[ORM\OneToMany(targetEntity: Team::class, mappedBy: 'game', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $teams;

    public function __construct()
    {
        $this->enigmas = new ArrayCollection();
        $this->teams = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getWelcomeMsg(): ?string
    {
        return $this->welcomeMsg;
    }

    public function setWelcomeMsg(string $welcomeMsg): static
    {
        $this->welcomeMsg = $welcomeMsg;

        return $this;
    }

    public function getFinalCode(): ?string
    {
        return $this->finalCode;
    }

    public function setFinalCode(string $finalCode): static
    {
        $this->finalCode = $finalCode;

        return $this;
    }

    public function isStarted(): bool
    {
        return $this->isStarted;
    }

    public function setIsStarted(bool $isStarted): static
    {
        $this->isStarted = $isStarted;

        return $this;
    }

    public function getStartedAt(): ?\DateTimeImmutable
    {
        return $this->startedAt;
    }

    public function setStartedAt(?\DateTimeImmutable $startedAt): static
    {
        $this->startedAt = $startedAt;

        return $this;
    }

    public function getEnigmas(): Collection
    {
        return $this->enigmas;
    }

    public function getActiveEnigmas(): Collection
    {
        return $this->enigmas->filter(fn($e) => $e->isActive());
    }

    public function getTeams(): Collection
    {
        return $this->teams;
    }
}
