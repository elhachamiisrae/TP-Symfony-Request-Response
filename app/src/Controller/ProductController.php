<?php

namespace App\Controller;

use App\DTO\Pagination;
use App\DTO\Search;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

class ProductController extends AbstractController
{
    #[Route(path: '/products', name: 'app_product_index')]
    public function list(
        Request $request,
        #[MapQueryString] Pagination $pagination = new Pagination(),
        #[MapRequestPayload] Search $search = new Search(),
        #[MapQueryParameter] string $term = '',
    ): Response {
        if ($request->isMethod('POST')) {
            dd(
                $term,
                $pagination,
                $search
            );
        }

        return $this->render('product/list.html.twig');
    }
}