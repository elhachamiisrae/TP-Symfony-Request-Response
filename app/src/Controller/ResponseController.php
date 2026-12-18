<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Attribute\Route;

class ResponseController extends AbstractController
{
    #[Route('/response/json', name: 'app_response_json')]
    public function jsonResponse(): JsonResponse
    {
        return $this->json([
            'id' => 1,
            'name' => 'Product 1',
            'price' => 100
        ]);
    }

    #[Route('/response/download', name: 'app_response_download')]
    public function download(): BinaryFileResponse
    {
        return $this->file(
            $this->getParameter('kernel.project_dir') . '/public/files/document.txt'
        );
    }

    #[Route('/response/google', name: 'app_response_google')]
    public function redirectToGoogle(): RedirectResponse
    {
        return $this->redirect('https://www.google.com');
    }

    #[Route('/response/home', name: 'app_response_home')]
    public function redirectToHome(): RedirectResponse
    {
        return $this->redirectToRoute('app_homepage');
    }
}