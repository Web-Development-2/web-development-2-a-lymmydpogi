<?php

namespace App\Entity;

use App\Repository\EventRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EventRepository::class)]
class Event
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column(length: 255)]
    private ?string $description = null;

    #[ORM\Column]
    private ?float $startDate = null;

    #[ORM\Column]
    private ?float $EndDate = null;

    #[ORM\Column]
    private ?float $price = null;

    #[ORM\Column(length: 255)]
    private ?string $status = null;

    #[ORM\Column(length: 255)]
    private ?string $MaxAttendendies = null;

    #[ORM\Column(length: 255)]
    private ?string $Venue = null;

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

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getStartDate(): ?float
    {
        return $this->startDate;
    }

    public function setStartDate(float $startDate): static
    {
        $this->startDate = $startDate;

        return $this;
    }

    public function getEndDate(): ?float
    {
        return $this->EndDate;
    }

    public function setEndDate(float $EndDate): static
    {
        $this->EndDate = $EndDate;

        return $this;
    }

    public function getPrice(): ?float
    {
        return $this->price;
    }

    public function setPrice(float $price): static
    {
        $this->price = $price;

        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getMaxAttendendies(): ?string
    {
        return $this->MaxAttendendies;
    }

    public function setMaxAttendendies(string $MaxAttendendies): static
    {
        $this->MaxAttendendies = $MaxAttendendies;

        return $this;
    }

    public function getVenue(): ?string
    {
        return $this->Venue;
    }

    public function setVenue(string $Venue): static
    {
        $this->Venue = $Venue;

        return $this;
    }
}
