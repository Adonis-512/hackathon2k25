<?php

namespace App\Controller;


use App\Entity\Contact;
use App\Entity\Newsletter;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\ActualiteRepository;
use App\Entity\Actualite;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class VisitorController extends AbstractController
{
    #[Route('/', name: 'app_home-v')]
public function index(ActualiteRepository $actualiteRepository): Response
{
    $actualites = $actualiteRepository->findAll();

    return $this->render('visitor/home.html.twig', [
        'actualites' => $actualites,
    ]);
}


    #[Route('/actualites-v', name: 'app_actualites-v')]
    public function actualites(): Response
    {
        return new RedirectResponse($this->generateUrl('app_home-v') .'#actualite');
    }
    
    

    #[Route('/actualite-v/{id}', name: 'app_actualite_detail-v')]
    public function actualiteDetail(Actualite $actualite): Response
    {
        return $this->render('visitor/actualite_detail.html.twig', [
            'actualite' => $actualite,
        ]);
    }

    // #[Route('/apropos-v', name: 'app_apropos-v')]
    // public function apropos(): Response
    // {
        // return $this->render('visitor/apropos.html.twig');
    // }

    #[Route('/contact-v', name: 'app_contact-v')]
    public function contact(): Response
    {
        return new RedirectResponse($this->generateUrl('app_home-v') . '#contact');
    }

    

    
#[Route('/newsletter-v', name: 'app_newsletter-v')]
public function newsletter(): Response
{
    return new RedirectResponse($this->generateUrl('app_home-v') . '#newsletters');
}

#[Route('/newsletter-submit-v', name: 'app_newsletter_submit-v', methods: ['POST'])]
public function newsletterSubmit(Request $request, EntityManagerInterface $em): Response
{
    $email = trim($request->request->get('email'));

    if ($email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $newsletter = new Newsletter();
        $newsletter->setEmail($email);
        $newsletter->setDateInscription(new \DateTime());

        $em->persist($newsletter);
        $em->flush();

        $this->addFlash('success', 'Inscription réussie à la newsletter.');
    } else {
        $this->addFlash('error', 'Veuillez saisir un email valide.');
    }

    return new RedirectResponse($this->generateUrl('app_home-v') . '#newsletters');
}

    
}


