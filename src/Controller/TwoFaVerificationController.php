<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TwoFaVerificationController extends AbstractController
{
    #[Route('/two-fa-verification', name: 'app_two_fa_verification')]
    public function index(): Response
    {
        return $this->render('two_fa_verification/index.html.twig', [
            'controller_name' => 'TwoFaVerificationController',
        ]);
    }
}
