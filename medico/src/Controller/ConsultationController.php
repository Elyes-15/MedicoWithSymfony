<?php

namespace App\Controller;

use App\Entity\Consultation;
use App\Form\ConsultationType;
use App\Repository\ConsultationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

#[Route('/consults')]
final class ConsultationController extends AbstractController
{
    #[Route('/', name: 'consult_index', methods: ['GET'])]
    public function index(Request $request, ConsultationRepository $repo): Response
    {
        $user = $this->getUser();
        $page = $request->query->getInt('page', 1);
        $limit = 10;

        $search = trim($request->query->get('search', ''));
        $sort = $request->query->get('sort', 'date_desc');

        if ($this->isGranted('ROLE_ADMIN')) {
            $qb = $repo->createQueryBuilder('c')
                ->join('c.patient', 'p');
        } elseif ($this->isGranted('ROLE_MED')) {
            $qb = $repo->createQueryBuilder('c')
                ->join('c.patient', 'p')
                ->where('c.medecin = :u')
                ->setParameter('u', $user);
        } elseif ($this->isGranted('ROLE_PATIENT')) {
            $qb = $repo->createQueryBuilder('c')
                ->join('c.patient', 'p')
                ->join('c.medecin', 'm')
                ->where('c.patient = :u')
                ->setParameter('u', $user);
        } else {
            throw new AccessDeniedHttpException('Accès refusé.');
        }

        if ($search !== '') {
            $qb->andWhere('p.nom LIKE :s OR p.prenom LIKE :s OR p.ssn LIKE :s OR c.date LIKE :s')
               ->setParameter('s', "%$search%");
        }

        if ($this->isGranted('ROLE_PATIENT')) {
            switch ($sort) {
                case 'date_asc':
                    $qb->orderBy('c.date', 'ASC');
                    break;
                case 'medecin_asc':
                    $qb->orderBy('m.nom', 'ASC');
                    break;
                case 'medecin_desc':
                    $qb->orderBy('m.nom', 'DESC');
                    break;
                default:
                    $qb->orderBy('c.date', 'DESC');
            }
        } else {
            $qb->orderBy('c.date', 'DESC');
        }

        $total = (clone $qb)->select('COUNT(c.id)')->getQuery()->getSingleScalarResult();

        $consultations = $qb
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();

        $totalPages = (int) ceil($total / $limit);

        return $this->render('consultation/list.html.twig', [
            'consultations' => $consultations,
            'current_page' => $page,
            'total_pages' => $totalPages,
            'search' => $search,
            'sort' => $sort,
        ]);
    }

    #[Route('/new', name: 'consult_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        if (! $this->isGranted('ROLE_ADMIN') && ! $this->isGranted('ROLE_MED')) {
            throw new AccessDeniedHttpException('Vous ne pouvez pas créer une consultation.');
        }

        $consultation = new Consultation();
        $consultation->setDate(new \DateTime());

        // 🔥 Médecin connecté = médecin de la consultation
        if ($this->isGranted('ROLE_MED')) {
            $consultation->setMedecin($user);
        }

        $form = $this->createForm(ConsultationType::class, $consultation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($consultation);
            $em->flush();
            return $this->redirectToRoute('consult_index');
        }

        return $this->render('consultation/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'consult_show', methods: ['GET'])]
    public function show(Consultation $consultation): Response
    {
        $user = $this->getUser();

        if ($this->isGranted('ROLE_ADMIN')) {
        } elseif ($this->isGranted('ROLE_MED')) {
            if ($consultation->getMedecin() !== $user) {
                throw new AccessDeniedHttpException('Vous ne pouvez pas voir cette consultation.');
            }
        } elseif ($this->isGranted('ROLE_PATIENT')) {
            if ($consultation->getPatient() !== $user) {
                throw new AccessDeniedHttpException('Vous ne pouvez pas voir cette consultation.');
            }
        } else {
            throw new AccessDeniedHttpException('Accès refusé.');
        }

        return $this->render('consultation/show.html.twig', [
            'consultation' => $consultation,
        ]);
    }

    #[Route('/{id}/edit', name: 'consult_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Consultation $consultation, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        if ($this->isGranted('ROLE_ADMIN')) {
        } elseif ($this->isGranted('ROLE_MED')) {
            if ($consultation->getMedecin() !== $user) {
                throw new AccessDeniedHttpException('Vous ne pouvez pas modifier cette consultation.');
            }
        } else {
            throw new AccessDeniedHttpException('Accès refusé.');
        }

        $form = $this->createForm(ConsultationType::class, $consultation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            return $this->redirectToRoute('consult_index');
        }

        return $this->render('consultation/edit.html.twig', [
            'consultation' => $consultation,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'consult_delete', methods: ['POST'])]
    public function delete(Request $request, Consultation $consultation, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        if ($this->isGranted('ROLE_ADMIN')) {
        } elseif ($this->isGranted('ROLE_MED')) {
            if ($consultation->getMedecin() !== $user) {
                throw new AccessDeniedHttpException('Vous ne pouvez pas supprimer cette consultation.');
            }
        } else {
            throw new AccessDeniedHttpException('Accès refusé.');
        }

        if ($this->isCsrfTokenValid('delete'.$consultation->getId(), $request->request->get('_token'))) {
            $em->remove($consultation);
            $em->flush();
        }

        return $this->redirectToRoute('consult_index');
    }

    #[Route('/{id}/delete', name: 'consult_delete_confirm', methods: ['GET'])]
    public function deleteConfirm(Consultation $consultation): Response
    {
        $user = $this->getUser();

        if ($this->isGranted('ROLE_ADMIN')) {
        } elseif ($this->isGranted('ROLE_MED')) {
            if ($consultation->getMedecin() !== $user) {
                throw new AccessDeniedHttpException('Vous ne pouvez pas supprimer cette consultation.');
            }
        } else {
            throw new AccessDeniedHttpException('Accès refusé.');
        }

        return $this->render('consultation/delete.html.twig', [
            'consultation' => $consultation,
        ]);
    }
}
