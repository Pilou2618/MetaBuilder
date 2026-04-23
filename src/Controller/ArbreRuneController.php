<?php

namespace App\Controller;

use App\Entity\ArbreRune;
use App\Form\ArbreRuneType;
use App\Repository\ArbreRuneRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/arbre/rune')]
final class ArbreRuneController extends AbstractController
{
    #[Route(name: 'app_arbre_rune_index', methods: ['GET'])]
    public function index(ArbreRuneRepository $arbreRuneRepository): Response
    {
        return $this->render('arbre_rune/index.html.twig', [
            'arbre_runes' => $arbreRuneRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_arbre_rune_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $arbreRune = new ArbreRune();
        $form = $this->createForm(ArbreRuneType::class, $arbreRune);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($arbreRune);
            $entityManager->flush();

            return $this->redirectToRoute('app_arbre_rune_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('arbre_rune/new.html.twig', [
            'arbre_rune' => $arbreRune,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_arbre_rune_show', methods: ['GET'])]
    public function show(ArbreRune $arbreRune): Response
    {
        return $this->render('arbre_rune/show.html.twig', [
            'arbre_rune' => $arbreRune,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_arbre_rune_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, ArbreRune $arbreRune, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ArbreRuneType::class, $arbreRune);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_arbre_rune_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('arbre_rune/edit.html.twig', [
            'arbre_rune' => $arbreRune,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_arbre_rune_delete', methods: ['POST'])]
    public function delete(Request $request, ArbreRune $arbreRune, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$arbreRune->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($arbreRune);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_arbre_rune_index', [], Response::HTTP_SEE_OTHER);
    }
}
