<?php
namespace App\Service;

use App\Entity\ApiToken;
use Doctrine\ORM\EntityManagerInterface;

class TokenService
{
    public function __construct(private EntityManagerInterface $em) {}

    public function create24hToken(): ApiToken
    {
        $tokenString = bin2hex(random_bytes(32)); // secure random token
        $expiresAt = new \DateTime('+24 hours');

        $apiToken = new ApiToken($tokenString, $expiresAt);
        $this->em->persist($apiToken);
        $this->em->flush();

        return $apiToken;
    }
}
