<?php

// src/State/ProductProcessor.php
namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;

class ProductProcessor implements ProcessorInterface
{
    public function __construct(
        private EntityManagerInterface $em,
        private Security $security
    ) {}

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = [])
    {
        if ($data instanceof Product) {
            // ✅ Automatically set logged-in user
            if (!$data->getUser()) {
                $data->setUser($this->security->getUser());
            }

            $this->em->persist($data);
            $this->em->flush();
        }

        return $data;
    }
}
