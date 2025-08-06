<?php

namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\ActualiteRepository;
use App\Repository\ContactRepository;
use App\Repository\NewsletterRepository;

class DashboardController extends AbstractController
{
    #[Route('/admin', name: 'app_admin_redirect')]
    public function redirectToDashboard(): Response
    {
        return $this->redirectToRoute('app_admin_dashboard');
    }
    #[Route('/admin/dashboard', name: 'app_admin_dashboard')]
    public function index(
        ActualiteRepository $actualiteRepo,
        ContactRepository $contactRepo,
        NewsletterRepository $newsletterRepo 
    ): Response {
        $nbActualites = $actualiteRepo->count([]);
        $nbContacts = $contactRepo->count([]);
        $nbNewsletters = $newsletterRepo->count([]);
    
        return $this->render('admin/dashboard/index.html.twig', [
            'nbActualites' => $nbActualites,
            'nbContacts' => $nbContacts,
            'nbNewsletters' => $nbNewsletters,
        ]);
    }
}
