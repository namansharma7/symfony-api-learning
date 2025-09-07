<?php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class ApiToken
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    private ?int $id = null;

    #[ORM\Column(type: "string", unique: true)]
    private string $token;

    #[ORM\Column(type: "datetime")]
    private \DateTime $expiresAt;

    #[ORM\Column(type: "boolean")]
    private bool $used = false;

    public function __construct(string $token, \DateTime $expiresAt)
    {
        $this->token = $token;
        $this->expiresAt = $expiresAt;
        $this->used = false;
    }

    public function getToken(): string { return $this->token; }
    public function getExpiresAt(): \DateTime { return $this->expiresAt; }
    public function isUsed(): bool { return $this->used; }
    public function markUsed(): void { $this->used = true; }
}
