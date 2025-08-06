<?php

namespace App\Controller;

use App\Entity\Contact;
use App\Form\ContactType;
use App\Repository\ContactRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

#[Route('/contact')]
class ContactController extends AbstractController
{
    #[Route('/', name: 'app_contact_index', methods: ['GET'])]
    public function index(ContactRepository $contactRepository): Response
    {
        return $this->render('contact/index.html.twig', [
            'contacts' => $contactRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_contact_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $contact = new Contact();
        $form = $this->createForm(ContactType::class, $contact);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($contact);
            $entityManager->flush();

            return $this->redirectToRoute('app_contact_index');
        }

        return $this->renderForm('contact/new.html.twig', [
            'contact' => $contact,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_contact_show', requirements: ['id' => '\d+'], methods: ['GET'])]
public function show(ContactRepository $contactRepository, int $id): Response

    {
        $contact = $contactRepository->find($id);

        if (!$contact) {
            throw $this->createNotFoundException('Contact non trouvé.');
        }

        return $this->render('contact/show.html.twig', [
            'contact' => $contact,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_contact_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, ContactRepository $contactRepository, EntityManagerInterface $entityManager, int $id): Response
    {
        $contact = $contactRepository->find($id);

        if (!$contact) {
            throw $this->createNotFoundException('Contact non trouvé.');
        }

        $form = $this->createForm(ContactType::class, $contact);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_contact_index');
        }

        return $this->renderForm('contact/edit.html.twig', [
            'contact' => $contact,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_contact_delete', methods: ['POST'])]
    public function delete(Request $request, ContactRepository $contactRepository, EntityManagerInterface $entityManager, int $id): Response
    {
        $contact = $contactRepository->find($id);

        if (!$contact) {
            throw $this->createNotFoundException('Contact non trouvé.');
        }

        if ($this->isCsrfTokenValid('delete' . $contact->getId(), $request->request->get('_token'))) {
            $entityManager->remove($contact);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_contact_index');
    }

    #[Route('/contact-submit-v', name: 'app_contact_submit-v', methods: ['POST'])]
    public function contactSubmit(Request $request, EntityManagerInterface $em, MailerInterface $mailer): Response
    {
        $nom = $request->request->get('nom');
        $email = $request->request->get('email');
        $messageText = $request->request->get('message');
    
        if ($nom && $email && $messageText) {
            $contact = new Contact();
            $contact->setNom($nom);
            $contact->setEmail($email);
            $contact->setMessage($messageText);
            $contact->setDateEnvoi(new \DateTime());
    
            $em->persist($contact);
            $em->flush();
    
            // Envoi de l'email de notification
            $emailNotification = (new Email())
                ->from('noreply@isfps.mg') // Adresse d’envoi (doit être autorisée dans ton SMTP)
                ->replyTo($email)          // Réponse dirigée vers la personne qui a envoyé le message
                ->to('test@isfps.mg') // Email admin destinataire
                ->subject('Nouveau message contact ISFPS')
                ->text(
                    "Un nouveau message a été envoyé via le formulaire de contact :\n\n" .
                    "Nom: $nom\n" .
                    "Email: $email\n" .
                    "Message:\n$messageText"
                );
    
            try {
                $mailer->send($emailNotification);
                $this->addFlash('success', 'Message envoyé avec succès.');
            } catch (\Exception $e) {
                $this->addFlash('error', 'Le message a été enregistré mais une erreur est survenue lors de l’envoi de l’email : ' . $e->getMessage());
            }
        } else {
            $this->addFlash('error', 'Tous les champs sont obligatoires.');
        }
    
        return $this->redirectToRoute('app_contact-v');
    }   




    
}
