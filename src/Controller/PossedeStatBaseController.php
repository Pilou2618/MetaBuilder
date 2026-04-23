<?php

namespace App\Controller;

use App\Entity\PossedeStatBase;
use App\Form\PossedeStatBaseType;
use App\Repository\PossedeStatBaseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/possede/stat/base')]
final class PossedeStatBaseController extends AbstractController
{
    #[Route(name: 'app_possede_stat_base_index', methods: ['GET'])]
    public function index(PossedeStatBaseRepository $possedeStatBaseRepository): Response
    {
        return $this->render('possede_stat_base/index.html.twig', [
            'possede_stat_bases' => $possedeStatBaseRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_possede_stat_base_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $possedeStatBase = new PossedeStatBase();
        $form = $this->createForm(PossedeStatBaseType::class, $possedeStatBase);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($possedeStatBase);
            $entityManager->flush();

            return $this->redirectToRoute('app_possede_stat_base_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('possede_stat_base/new.html.twig', [
            'possede_stat_base' => $possedeStatBase,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_possede_stat_base_show', methods: ['GET'])]
    public function show(PossedeStatBase $possedeStatBase): Response
    {
        return $this->render('possede_stat_base/show.html.twig', [
            'possede_stat_base' => $possedeStatBase,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_possede_stat_base_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, PossedeStatBase $possedeStatBase, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(PossedeStatBaseType::class, $possedeStatBase);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_possede_stat_base_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('possede_stat_base/edit.html.twig', [
            'possede_stat_base' => $possedeStatBase,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_possede_stat_base_delete', methods: ['POST'])]
    public function delete(Request $request, PossedeStatBase $possedeStatBase, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$possedeStatBase->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($possedeStatBase);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_possede_stat_base_index', [], Response::HTTP_SEE_OTHER);
    }
}
