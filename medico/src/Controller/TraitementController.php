<?php

namespace App\Controller;

use App\Entity\Traitement;
use App\Entity\Consultation;
use App\Form\TraitementType;
use App\Repository\TraitementRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

#[Route('/consults/{consultId}/traitements')]
class TraitementController extends AbstractController
{
    #[Route('', name: 'traitement_index', methods: ['GET'])]
    public function index(int $consultId, Request $request, TraitementRepository $repo, EntityManagerInterface $em): Response
    {
        $consultation = $em->getRepository(Consultation::class)->find($consultId);
        $user = $this->getUser();

        if ($this->isGranted('ROLE_ADMIN')) {
        } elseif ($this->isGranted('ROLE_MED')) {
            if ($consultation->getMedecin() !== $user) {
                throw new AccessDeniedHttpException('Accès refusé.');
            }
        } elseif ($this->isGranted('ROLE_PATIENT')) {
            if ($consultation->getPatient() !== $user) {
                throw new AccessDeniedHttpException('Accès refusé.');
            }
        } else {
            throw new AccessDeniedHttpException('Accès refusé.');
        }

        $page = $request->query->getInt('page', 1);
        $limit = 10;

        $qb = $repo->createQueryBuilder('t')
            ->where('t.consultation = :c')
            ->setParameter('c', $consultation)
            ->orderBy('t.id', 'DESC');

        $total = (clone $qb)->select('COUNT(t.id)')->getQuery()->getSingleScalarResult();

        $traitements = $qb
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();

        $totalPages = (int) ceil($total / $limit);

        return $this->render('traitement/index.html.twig', [
            'consultation' => $consultation,
            'traitements' => $traitements,
            'current_page' => $page,
            'total_pages' => $totalPages,
            'consultId' => $consultId,
        ]);
    }

    #[Route('/new', name: 'traitement_new', methods: ['GET', 'POST'])]
    public function new(int $consultId, Request $request, EntityManagerInterface $em): Response
    {
        $consultation = $em->getRepository(Consultation::class)->find($consultId);
        $user = $this->getUser();

        if (! $this->isGranted('ROLE_ADMIN') &&
            ! ($this->isGranted('ROLE_MED') && $consultation->getMedecin() === $user)) {
            throw new AccessDeniedHttpException('Accès refusé.');
        }

        $traitement = new Traitement();
        $traitement->setConsultation($consultation);

        $form = $this->createForm(TraitementType::class, $traitement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($traitement);
            $em->flush();
            return $this->redirectToRoute('traitement_index', ['consultId' => $consultId]);
        }

        return $this->render('traitement/new.html.twig', [
            'form' => $form,
            'consultation' => $consultation,
        ]);
    }

    #[Route('/{id}/edit', name: 'traitement_edit', methods: ['GET', 'POST'])]
    public function edit(int $consultId, Traitement $traitement, Request $request, EntityManagerInterface $em): Response
    {
        $consultation = $traitement->getConsultation();
        $user = $this->getUser();

        if (! $this->isGranted('ROLE_ADMIN') &&
            ! ($this->isGranted('ROLE_MED') && $consultation->getMedecin() === $user)) {
            throw new AccessDeniedHttpException('Accès refusé.');
        }

        $form = $this->createForm(TraitementType::class, $traitement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            return $this->redirectToRoute('traitement_index', ['consultId' => $consultId]);
        }

        return $this->render('traitement/edit.html.twig', [
            'form' => $form,
            'traitement' => $traitement,
            'consultId' => $consultId,
        ]);
    }

    #[Route('/{id}/delete', name: 'traitement_delete', methods: ['GET', 'POST'])]
    public function delete(int $consultId, Traitement $traitement, EntityManagerInterface $em): Response
    {
        $consultation = $traitement->getConsultation();
        $user = $this->getUser();

        if (! $this->isGranted('ROLE_ADMIN') &&
            ! ($this->isGranted('ROLE_MED') && $consultation->getMedecin() === $user)) {
            throw new AccessDeniedHttpException('Accès refusé.');
        }

        $em->remove($traitement);
        $em->flush();

        return $this->redirectToRoute('traitement_index', ['consultId' => $consultId]);
    }

    #[Route('/{id}', name: 'traitement_show', methods: ['GET'])]
    public function show(int $consultId, Traitement $traitement): Response
    {
        $consultation = $traitement->getConsultation();
        $user = $this->getUser();

        if ($this->isGranted('ROLE_ADMIN')) {
        } elseif ($this->isGranted('ROLE_MED')) {
            if ($consultation->getMedecin() !== $user) {
                throw new AccessDeniedHttpException('Accès refusé.');
            }
        } elseif ($this->isGranted('ROLE_PATIENT')) {
            if ($consultation->getPatient() !== $user) {
                throw new AccessDeniedHttpException('Accès refusé.');
            }
        } else {
            throw new AccessDeniedHttpException('Accès refusé.');
        }

        return $this->render('traitement/show.html.twig', [
            'traitement' => $traitement,
            'consultId' => $consultId,
        ]);
    }
}
