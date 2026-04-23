<?php

namespace App\Controller;

use App\Entity\Appartient;
use App\Form\AppartientType;
use App\Repository\AppartientRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/appartient')]
final class AppartientController extends AbstractController
{
    #[Route(name: 'app_appartient_index', methods: ['GET'])]
    public function index(AppartientRepository $appartientRepository): Response
    {
        return $this->render('appartient/index.html.twig', [
            'appartients' => $appartientRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_appartient_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $appartient = new Appartient();
        $form = $this->createForm(AppartientType::class, $appartient);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($appartient);
            $entityManager->flush();

            return $this->redirectToRoute('app_appartient_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('appartient/new.html.twig', [
            'appartient' => $appartient,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_appartient_show', methods: ['GET'])]
    public function show(Appartient $appartient): Response
    {
        return $this->render('appartient/show.html.twig', [
            'appartient' => $appartient,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_appartient_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Appartient $appartient, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(AppartientType::class, $appartient);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_appartient_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('appartient/edit.html.twig', [
            'appartient' => $appartient,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_appartient_delete', methods: ['POST'])]
    public function delete(Request $request, Appartient $appartient, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$appartient->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($appartient);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_appartient_index', [], Response::HTTP_SEE_OTHER);
    }
}
