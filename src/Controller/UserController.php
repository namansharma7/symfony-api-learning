<?php
namespace App\Controller;

use App\Entity\ApiToken;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

class UserController extends AbstractController
{
    #[Route('/api/users', name: 'get_users', methods: ['GET'])]
    public function list(
        Request $request, 
        EntityManagerInterface $em, 
        UserRepository $userRepo
    ): JsonResponse {
        // Get token from Authorization header
        $authHeader = $request->headers->get('Authorization');
        if (!$authHeader || !str_starts_with($authHeader, 'Bearer ')) {
            return $this->json(['error' => 'Missing token'], 401);
        }

        $tokenString = substr($authHeader, 7);

        // Find token in DB
        $token = $em->getRepository(ApiToken::class)->findOneBy(['token' => $tokenString]);

        if (!$token) {
            return $this->json(['error' => 'Invalid token'], 401);
        }

        // Check expiry
        if ($token->getExpiresAt() < new \DateTime()) {
            return $this->json(['error' => 'Token expired'], 401);
        }

        // Optional: one-time use only
        // if ($token->isUsed()) {
        //     return $this->json(['error' => 'Token already used'], 401);
        // }
        // $token->markUsed();
        // $em->flush();

        // Fetch users
        $users = $userRepo->findAll();

        return $this->json($users);
    }
}
