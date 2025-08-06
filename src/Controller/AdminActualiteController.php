<?php
// src/Controller/AdminActualiteController.php

namespace App\Controller;

use App\Entity\Actualite;
use App\Form\ActualiteType;
use App\Repository\ActualiteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\String\Slugger\SluggerInterface;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\Filesystem\Filesystem;

#[Route('/admin/actualite')]
class AdminActualiteController extends AbstractController
{
    #[Route('/', name: 'admin_actualite_index', methods: ['GET'])]
    public function index(ActualiteRepository $actualiteRepository): Response
    {
        return $this->render('actualite/index.html.twig', [
            'actualites' => $actualiteRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'admin_actualite_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager,
        ParameterBagInterface $params,
        SluggerInterface $slugger
    ): Response {
        $actualite = new Actualite();
        $form = $this->createForm(ActualiteType::class, $actualite);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $imageFile = $form->get('image')->getData();

            if ($imageFile) {
                $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$imageFile->guessExtension();

                try {
                    $imageFile->move(
                        $params->get('actualites_directory'),
                        $newFilename
                    );
                    $actualite->setImage($newFilename);
                } catch (FileException $e) {
                    $this->addFlash('danger', "Erreur lors de l'envoi de l'image.");
                }
            }

            $entityManager->persist($actualite);
            $entityManager->flush();

            return $this->redirectToRoute('admin_actualite_index');
        }

        return $this->renderForm('actualite/new.html.twig', [
            'actualite' => $actualite,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'admin_actualite_show', methods: ['GET'])]
    public function show(Actualite $actualite): Response
    {
        return $this->render('actualite/show.html.twig', [
            'actualite' => $actualite,
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_actualite_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        Actualite $actualite,
        EntityManagerInterface $entityManager,
        ParameterBagInterface $params,
        SluggerInterface $slugger
    ): Response {
        $form = $this->createForm(ActualiteType::class, $actualite);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $imageFile = $form->get('image')->getData();

            if ($imageFile) {
                $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$imageFile->guessExtension();

                try {
                    $imageFile->move(
                        $params->get('actualites_directory'),
                        $newFilename
                    );

                    // Supprimer l'ancienne image si elle existe
                    $filesystem = new Filesystem();
                    if ($actualite->getImage()) {
                        $oldImagePath = $params->get('actualites_directory').'/'.$actualite->getImage();
                        if ($filesystem->exists($oldImagePath)) {
                            $filesystem->remove($oldImagePath);
                        }
                    }

                    $actualite->setImage($newFilename);
                } catch (FileException $e) {
                    $this->addFlash('danger', "Erreur lors de l'envoi de l'image.");
                }
            }

            $entityManager->flush();

            return $this->redirectToRoute('admin_actualite_index');
        }

        return $this->renderForm('actualite/edit.html.twig', [
            'actualite' => $actualite,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'admin_actualite_delete', methods: ['POST'])]
    public function delete(Request $request, Actualite $actualite, EntityManagerInterface $entityManager, ParameterBagInterface $params): Response
    {
        if ($this->isCsrfTokenValid('delete'.$actualite->getId(), $request->request->get('_token'))) {
            // Supprimer le fichier image associé s'il existe
            $filesystem = new Filesystem();
            if ($actualite->getImage()) {
                $imagePath = $params->get('actualites_directory').'/'.$actualite->getImage();
                if ($filesystem->exists($imagePath)) {
                    $filesystem->remove($imagePath);
                }
            }

            $entityManager->remove($actualite);
            $entityManager->flush();
        }

        return $this->redirectToRoute('admin_actualite_index');
    }
}
