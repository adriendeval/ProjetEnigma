<?php

namespace App\Entity;

use App\Repository\EnigmaRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EnigmaRepository::class)]
class Enigma
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'enigmas')]
    private ?Type $type = null;

    #[ORM\Column(nullable: true)]
    private ?int $order_number = null;

    #[ORM\Column(length: 150)]
    private ?string $title = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $instruction = null;

    #[ORM\Column(length: 16)]
    private ?string $secret_code = null;

    /**
     * @var Collection<int, Thumbnail>
     */
    #[ORM\ManyToMany(targetEntity: Thumbnail::class, inversedBy: 'enigmas')]
    private Collection $thumbnail;

    #[ORM\ManyToOne(inversedBy: 'enigma')]
    private ?Game $game = null;

    public function __construct()
    {
        $this->thumbnail = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getType(): ?Type
    {
        return $this->type;
    }

    public function setType(?Type $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getOrderNumber(): ?int
    {
        return $this->order_number;
    }

    public function setOrderNumber(?int $order_number): static
    {
        $this->order_number = $order_number;

        return $this;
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

    public function getInstruction(): ?string
    {
        return $this->instruction;
    }

    public function setInstruction(?string $instruction): static
    {
        $this->instruction = $instruction;

        return $this;
    }

    public function getSecretCode(): ?string
    {
        return $this->secret_code;
    }

    public function setSecretCode(string $secret_code): static
    {
        $this->secret_code = $secret_code;

        return $this;
    }

    /**
     * @return Collection<int, Thumbnail>
     */
    public function getThumbnail(): Collection
    {
        return $this->thumbnail;
    }

    public function addThumbnail(Thumbnail $thumbnail): static
    {
        if (!$this->thumbnail->contains($thumbnail)) {
            $this->thumbnail->add($thumbnail);
        }

        return $this;
    }

    public function removeThumbnail(Thumbnail $thumbnail): static
    {
        $this->thumbnail->removeElement($thumbnail);

        return $this;
    }

    public function getGame(): ?Game
    {
        return $this->game;
    }

    public function setGame(?Game $game): static
    {
        $this->game = $game;

        return $this;
    }
}
