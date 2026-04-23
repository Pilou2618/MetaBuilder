<?php

namespace App\Controller;

use App\Entity\SetRune;
use App\Form\SetRuneType;
use App\Repository\SetRuneRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/set/rune')]
final class SetRuneController extends AbstractController
{
    #[Route(name: 'app_set_rune_index', methods: ['GET'])]
    public function index(SetRuneRepository $setRuneRepository): Response
    {
        return $this->render('set_rune/index.html.twig', [
            'set_runes' => $setRuneRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_set_rune_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $setRune = new SetRune();
        $form = $this->createForm(SetRuneType::class, $setRune);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($setRune);
            $entityManager->flush();

            return $this->redirectToRoute('app_set_rune_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('set_rune/new.html.twig', [
            'set_rune' => $setRune,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_set_rune_show', methods: ['GET'])]
    public function show(SetRune $setRune): Response
    {
        return $this->render('set_rune/show.html.twig', [
            'set_rune' => $setRune,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_set_rune_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, SetRune $setRune, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(SetRuneType::class, $setRune);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_set_rune_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('set_rune/edit.html.twig', [
            'set_rune' => $setRune,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_set_rune_delete', methods: ['POST'])]
    public function delete(Request $request, SetRune $setRune, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$setRune->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($setRune);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_set_rune_index', [], Response::HTTP_SEE_OTHER);
    }
}
