<?php

namespace App\Controller\Sandbox;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class OverviewController extends AbstractController
{
    #[Route('/sandbox/overview', name: 'sandbox_overview')]
    public function indexAction(): Response
    {
        return new Response('<body><h1>Hello world</h1></body>');
    }

    #[Route('/sandbox/overview/hello2', name: 'sandbox_overview_hello2')]
    public function hello2Action(): Response
    {
        // Utilisation méthodes de AbstractController pour appeler le template qui gère l'affichage
        return $this->render('Sandbox/Overview/hello2.html.twig');
    }

    #[Route('/sandbox/overview/hello3', name: 'sandbox_overview_hello3')]
    public function hello3Action(): Response
    {
        // Envoie de deux arguments à la Vue : une chaine et un tableau de chaines
        // La vue reçoit 'prenom' et 'jeux'.
        $args = array(
            'prenom' => 'Gilles',
            'jeux' => ['Minecraft', 'RaceRoom Racing', 'Assetto Corsa', 'Dirt Rally 2.0'],
        );
        return $this->render('Sandbox/Overview/hello3.html.twig', $args);
    }

    #[Route('/sandbox/overview/hello4', name: 'sandbox_overview_hello4')]
    public function hello4Action(): Response
    {
        $args = array(
            'prenom' => 'Gilles',
            'jeux' => ['Minecraft', 'RaceRoom Racing', 'Assetto Corsa', 'Dirt Rally 2.0'],
        );
        return $this->render('Sandbox/Overview/hello4.html.twig', $args);
    }
}
