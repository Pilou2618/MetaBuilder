<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        // Simulation basée sur ton MCD
        $derniersBuilds = [
            [
                'id' => 1,
                'NomBuild' => 'Jinx Létalité S14',
                'DateCreation' => '2024-02-15',
                'Client' => ['Identifiant' => 'DarkSasuke99'], // Table Client
                'Personnage' => ['NomPersonnage' => 'Jinx', 'Titre' => 'Gâchette folle'], // Table Personnage
                'Items' => [ // Table Item via Appartient
                    ['NomItem' => 'Lame spectre de Youmuu'],
                    ['NomItem' => 'Percepteur'],
                    ['NomItem' => 'Salutations de Dominik']
                ],
                'Runes' => [ // Table ArbreRune via SetRune
                    ['NomArbre' => 'Précision', 'Type' => 'Principal'],
                    ['NomArbre' => 'Inspiration', 'Type' => 'Secondaire']
                ]
            ],
            [
                'id' => 2,
                'NomBuild' => 'Aatrox Bruiser Invincible',
                'DateCreation' => '2024-02-14',
                'Client' => ['Identifiant' => 'TopDiff'],
                'Personnage' => ['NomPersonnage' => 'Aatrox', 'Titre' => 'Épée des Darkin'],
                'Items' => [
                    ['NomItem' => 'Ciel éventré'],
                    ['NomItem' => 'Lance de Shojin'],
                    ['NomItem' => 'Gage de Sterak']
                ],
                'Runes' => [
                    ['NomArbre' => 'Conquérant', 'Type' => 'Principal'],
                    ['NomArbre' => 'Volonté', 'Type' => 'Secondaire']
                ]
            ]
        ];

        return $this->render('home/index.html.twig', [
            'builds' => $derniersBuilds,
        ]);
    }
}
