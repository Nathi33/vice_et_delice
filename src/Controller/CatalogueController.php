<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class CatalogueController extends AbstractController
{
    #[Route('/catalogue', name: 'app_catalogue')]
    public function index(): Response
    {
        // Temporaire : données fictives en attendant ton import XML / BDD
        $products = [
            [
                'id' => 1,
                'title' => 'Coffret Sensation Velours',
                'price_with_taxes' => 49.90,
                'available' => 12,
                'image' => 'https://via.placeholder.com/600x800?text=Produit+1',
                'short_description' => 'Une expérience élégante et raffinée.'
            ],
            [
                'id' => 2,
                'title' => 'Bougie Massage Satin',
                'price_with_taxes' => 24.90,
                'available' => 8,
                'image' => 'https://via.placeholder.com/600x800?text=Produit+2',
                'short_description' => 'Une atmosphère douce et sensuelle.'
            ],
            [
                'id' => 3,
                'title' => 'Accessoire Secret Élégance',
                'price_with_taxes' => 69.90,
                'available' => 0,
                'image' => 'https://via.placeholder.com/600x800?text=Produit+3',
                'short_description' => 'Un design premium, discret et sophistiqué.'
            ],
        ];

        return $this->render('catalogue/index.html.twig', [
            'products' => $products,
        ]);
    }
}