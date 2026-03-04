<?php

namespace App\Controller;

use App\Entity\Message;
use App\Entity\User;
use App\Form\MessageType;
use App\Repository\MessageRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
#[Route('/messages')]
class MessageController extends AbstractController
{
    #[Route('', name: 'message_index', methods: ['GET'])]
    public function index(MessageRepository $repo): Response
    {
        $user = $this->getUser();
        $recus = $repo->findBy(['destinataire' => $user], ['dateEnvoi' => 'DESC']);
        $envoyes = $repo->findBy(['expediteur' => $user], ['dateEnvoi' => 'DESC']);

        return $this->render('message/index.html.twig', [
            'recus' => $recus,
            'envoyes' => $envoyes,
        ]);
    }

    #[Route('/new/{userId}', name: 'message_new', methods: ['GET', 'POST'])]
    public function new(int $userId, Request $request, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        $destinataire = $em->getRepository(User::class)->find($userId);

        if (!$destinataire) {
            throw $this->createNotFoundException('Utilisateur introuvable');
        }

        // 🔥 Sécurité 1 : empêcher patient → patient
        if (in_array('ROLE_PATIENT', $user->getRoles()) && in_array('ROLE_PATIENT', $destinataire->getRoles())) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas contacter un autre patient.');
        }

        // 🔥 Sécurité 2 : empêcher médecin → patient qui n’est pas le sien
        if (in_array('ROLE_MED', $user->getRoles())) {

            $isMyPatient = false;

            // Le médecin ne peut écrire qu'à ses propres patients
            foreach ($user->getConsultationsMedecin() as $consult) {
                if ($consult->getPatient() === $destinataire) {
                    $isMyPatient = true;
                    break;
                }
            }

            if (!$isMyPatient && !in_array('ROLE_ADMIN', $user->getRoles())) {
                throw $this->createAccessDeniedException('Ce patient ne fait pas partie de vos consultations.');
            }
        }

        $message = new Message();
        $message->setDestinataire($destinataire);
        $message->setExpediteur($user);
        $message->setDateEnvoi(new \DateTime());
        $message->setLu(false);

        $form = $this->createForm(MessageType::class, $message);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($message);
            $em->flush();
            $this->addFlash('success', 'Message envoyé !');
            return $this->redirectToRoute('message_index');
        }

        return $this->render('message/new.html.twig', [
            'form' => $form,
            'destinataire' => $destinataire,
        ]);
    }

    #[Route('/{id}', name: 'message_show', methods: ['GET'])]
    public function show(Message $message, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        if ($message->getDestinataire() !== $user && $message->getExpediteur() !== $user) {
            throw $this->createAccessDeniedException();
        }

        if ($message->getDestinataire() === $user && !$message->isLu()) {
            $message->setLu(true);
            $em->flush();
        }

        return $this->render('message/show.html.twig', [
            'message' => $message,
        ]);
    }

    #[Route('/{id}/reply', name: 'message_reply', methods: ['GET', 'POST'])]
    public function reply(Message $messageOriginal, Request $request, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        if ($messageOriginal->getDestinataire() !== $user && $messageOriginal->getExpediteur() !== $user) {
            throw $this->createAccessDeniedException();
        }

        $destinataire = $messageOriginal->getExpediteur() === $user
            ? $messageOriginal->getDestinataire()
            : $messageOriginal->getExpediteur();

        $reponse = new Message();
        $reponse->setExpediteur($user);
        $reponse->setDestinataire($destinataire);
        $reponse->setDateEnvoi(new \DateTime());
        $reponse->setLu(false);

        $form = $this->createForm(MessageType::class, $reponse);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($reponse);
            $em->flush();
            $this->addFlash('success', 'Réponse envoyée !');
            return $this->redirectToRoute('message_index');
        }

        return $this->render('message/new.html.twig', [
            'form' => $form,
            'destinataire' => $destinataire,
        ]);
    }
}
