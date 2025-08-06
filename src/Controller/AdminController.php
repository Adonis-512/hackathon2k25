<?php

namespace App\Controller;

use App\Repository\ActualiteRepository;
use App\Repository\ContactRepository;
use App\Repository\NewsletterRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;


class AdminController extends AbstractController
{
    #[Route('/admin', name: 'admin_dashboard')]
    #[Route('/admin', name: 'app_admin')]

    public function index(): Response
    {
        return $this->render('admin/dashboard/index.html.twig', [
            'controller_name' => 'AdminController',
        ]);
    }
    #[Route('/admin/dashboard', name: 'admin_dashboard')]
    public function dashboard(
        ActualiteRepository $actualiteRepo,
        ContactRepository $contactRepo,
        NewsletterRepository $newsletterRepo
    ): Response {
        // Récupérer les nombres
        $nbActualites = $actualiteRepo->count([]);
        $nbContacts = $contactRepo->count([]);
        $nbNewsletters = $newsletterRepo->count([]);

        // Envoyer à la vue
        return $this->render('admin/dashboard/index.html.twig', [
            'nbActualites' => $nbActualites,
            'nbContacts' => $nbContacts,
            'nbNewsletters' => $nbNewsletters,
        ]);
    }

}
