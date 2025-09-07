<?php
namespace App\Controller;

use App\Service\TokenService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

class TokenController extends AbstractController
{
    #[Route('/api/generate-token', name: 'generate_token', methods: ['POST'])]
    public function generate(TokenService $tokenService): JsonResponse
    {
        $token = $tokenService->create24hToken();

        return $this->json([
            'token' => $token->getToken(),
            'expiresAt' => $token->getExpiresAt()->format('Y-m-d H:i:s')
        ]);
    }
}
