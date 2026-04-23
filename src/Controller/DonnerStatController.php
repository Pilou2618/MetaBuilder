<?php

namespace App\Controller;

use App\Entity\DonnerStat;
use App\Form\DonnerStatType;
use App\Repository\DonnerStatRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/donner/stat')]
final class DonnerStatController extends AbstractController
{
    #[Route(name: 'app_donner_stat_index', methods: ['GET'])]
    public function index(DonnerStatRepository $donnerStatRepository): Response
    {
        return $this->render('donner_stat/index.html.twig', [
            'donner_stats' => $donnerStatRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_donner_stat_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $donnerStat = new DonnerStat();
        $form = $this->createForm(DonnerStatType::class, $donnerStat);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($donnerStat);
            $entityManager->flush();

            return $this->redirectToRoute('app_donner_stat_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('donner_stat/new.html.twig', [
            'donner_stat' => $donnerStat,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_donner_stat_show', methods: ['GET'])]
    public function show(DonnerStat $donnerStat): Response
    {
        return $this->render('donner_stat/show.html.twig', [
            'donner_stat' => $donnerStat,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_donner_stat_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, DonnerStat $donnerStat, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(DonnerStatType::class, $donnerStat);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_donner_stat_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('donner_stat/edit.html.twig', [
            'donner_stat' => $donnerStat,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_donner_stat_delete', methods: ['POST'])]
    public function delete(Request $request, DonnerStat $donnerStat, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$donnerStat->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($donnerStat);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_donner_stat_index', [], Response::HTTP_SEE_OTHER);
    }
}
