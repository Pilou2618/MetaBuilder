<?php

namespace App\Controller;

use App\Entity\Rune;
use App\Form\RuneType;
use App\Repository\RuneRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/rune')]
final class RuneController extends AbstractController
{
    #[Route(name: 'app_rune_index', methods: ['GET'])]
    public function index(RuneRepository $runeRepository): Response
    {
        return $this->render('rune/index.html.twig', [
            'runes' => $runeRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_rune_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $rune = new Rune();
        $form = $this->createForm(RuneType::class, $rune);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($rune);
            $entityManager->flush();

            return $this->redirectToRoute('app_rune_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('rune/new.html.twig', [
            'rune' => $rune,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_rune_show', methods: ['GET'])]
    public function show(Rune $rune): Response
    {
        return $this->render('rune/show.html.twig', [
            'rune' => $rune,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_rune_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Rune $rune, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(RuneType::class, $rune);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_rune_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('rune/edit.html.twig', [
            'rune' => $rune,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_rune_delete', methods: ['POST'])]
    public function delete(Request $request, Rune $rune, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$rune->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($rune);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_rune_index', [], Response::HTTP_SEE_OTHER);
    }
}
