<?php

namespace App\Controller;

use App\Entity\Ad;
use App\Repository\AdRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
#[Route('/admin')]
final class AdminAdController extends AbstractController
{
    #[Route('/ads', name: 'admin_ads', methods: ['GET'])]
    public function ads(AdRepository $adRepository): Response
    {
        $pendingAds = $adRepository->findBy(['isPublished' => false], ['createdAt' => 'DESC']);
        $publishedAds = $adRepository->findBy(['isPublished' => true], ['createdAt' => 'DESC']);

        return $this->render('admin/ads.html.twig', [
            'pendingAds' => $pendingAds,
            'publishedAds' => $publishedAds,
        ]);
    }

    #[Route('/ads/{id}/toggle', name: 'admin_ads_toggle', methods: ['POST'])]
    public function toggle(Ad $ad, EntityManagerInterface $em): Response
    {
        $ad->setIsPublished(!$ad->isPublished());
        $em->flush();

        $this->addFlash('success', $ad->isPublished() ? 'Annonce publiée ✅' : 'Annonce dépubliée ✅');

        return $this->redirectToRoute('admin_ads');
    }
}