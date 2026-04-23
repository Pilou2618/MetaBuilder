<?php

namespace App\Controller;

use App\Entity\Gerer;
use App\Form\GererType;
use App\Repository\GererRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/gerer')]
final class GererController extends AbstractController
{
    #[Route(name: 'app_gerer_index', methods: ['GET'])]
    public function index(GererRepository $gererRepository): Response
    {
        return $this->render('gerer/index.html.twig', [
            'gerers' => $gererRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_gerer_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $gerer = new Gerer();
        $form = $this->createForm(GererType::class, $gerer);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($gerer);
            $entityManager->flush();

            return $this->redirectToRoute('app_gerer_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('gerer/new.html.twig', [
            'gerer' => $gerer,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_gerer_show', methods: ['GET'])]
    public function show(Gerer $gerer): Response
    {
        return $this->render('gerer/show.html.twig', [
            'gerer' => $gerer,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_gerer_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Gerer $gerer, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(GererType::class, $gerer);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_gerer_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('gerer/edit.html.twig', [
            'gerer' => $gerer,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_gerer_delete', methods: ['POST'])]
    public function delete(Request $request, Gerer $gerer, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$gerer->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($gerer);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_gerer_index', [], Response::HTTP_SEE_OTHER);
    }
}
