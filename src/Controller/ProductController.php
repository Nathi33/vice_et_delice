<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class ProductController extends AbstractController
{
    #[Route('/produit/{id}', name: 'app_product_show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        // Temporaire : simulation produit
        $product = [
            'id' => $id,
            'title' => 'Produit Détaillé ' . $id,
            'price_with_taxes' => 59.90,
            'available' => 5,
            'image' => 'https://via.placeholder.com/800x1000?text=Produit+' . $id,
            'html_description' => '<p>Une description élégante, premium et immersive du produit. Idéale pour une ambiance chic et sensuelle.</p>',
            'shipping_weight' => '0.35 kg',
            'size' => '18 x 6 x 4 cm',
        ];

        return $this->render('product/show.html.twig', [
            'product' => $product,
        ]);
    }
}