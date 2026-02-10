<?php

namespace App\Controller;

use App\Entity\Ad;
use App\Form\AdType;
use App\Repository\AdRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/ad')]
final class AdController extends AbstractController
{
    #[IsGranted('ROLE_USER')]
    #[Route('/my-ads', name: 'app_ad_my_ads', methods: ['GET'])]
    public function myAds(AdRepository $adRepository): Response
    {
        $ads = $adRepository->findBy(
            ['author' => $this->getUser()],
            ['createdAt' => 'DESC']
        );

        return $this->render('ad/my_ads.html.twig', [
            'ads' => $ads,
        ]);
    }

    #[Route('', name: 'app_ad_index', methods: ['GET'])]
    public function index(AdRepository $adRepository): Response
    {
        // Liste publique : uniquement les annonces publiées
        $ads = $adRepository->findBy(
            ['isPublished' => true],
            ['createdAt' => 'DESC']
        );

        return $this->render('ad/index.html.twig', [
            'ads' => $ads,
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/new', name: 'app_ad_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $ad = new Ad();

        $form = $this->createForm(AdType::class, $ad);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $ad->setAuthor($this->getUser());
            $ad->setIsPublished(false);

            $entityManager->persist($ad);
            $entityManager->flush();

            $this->addFlash('success', 'Annonce créée !');
            return $this->redirectToRoute('app_ad_my_ads');
        }

        return $this->render('ad/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'app_ad_show', methods: ['GET'])]
    public function show(Ad $ad): Response
    {
        // Public : uniquement si publiée
        if (!$ad->isPublished()) {
            // Sinon, seulement auteur ou admin
            $user = $this->getUser();
            if (!$user || ($ad->getAuthor() !== $user && !$this->isGranted('ROLE_ADMIN'))) {
                throw $this->createNotFoundException();
            }
        }

        return $this->render('ad/show.html.twig', [
            'ad' => $ad,
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/{id}/edit', name: 'app_ad_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Ad $ad, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessOwnerOrAdmin($ad);

        $form = $this->createForm(AdType::class, $ad);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Annonce modifiée.');

            return $this->redirectToRoute('app_ad_my_ads');
        }

        return $this->render('ad/edit.html.twig', [
            'ad' => $ad,
            'form' => $form->createView(),
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/{id}', name: 'app_ad_delete', methods: ['POST'])]
    public function delete(Request $request, Ad $ad, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessOwnerOrAdmin($ad);

        if ($this->isCsrfTokenValid('delete'.$ad->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($ad);
            $entityManager->flush();

            $this->addFlash('success', 'Annonce supprimée.');
        }

        return $this->redirectToRoute('app_ad_my_ads');
    }

    private function denyAccessUnlessOwnerOrAdmin(Ad $ad): void
    {
        $user = $this->getUser();
        if (!$user) {
            throw $this->createAccessDeniedException();
        }

        if ($ad->getAuthor() !== $user && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException();
        }
    }
}