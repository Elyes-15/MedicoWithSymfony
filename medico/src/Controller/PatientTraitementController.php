<?php

namespace App\Controller;

use App\Entity\Traitement;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

#[Route('/patient')]
class PatientTraitementController extends AbstractController
{
    #[Route('/mes-traitements', name: 'patient_traitements')]
    public function mesTraitements(EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        if (! $this->isGranted('ROLE_PATIENT')) {
            throw new AccessDeniedHttpException('Accès refusé.');
        }

        $today = new \DateTime();

        
        $ongoing = $em->getRepository(Traitement::class)
            ->createQueryBuilder('t')
            ->join('t.consultation', 'c')
            ->where('c.patient = :p')
            ->andWhere('t.dateFin >= :today')
            ->setParameter('p', $user)
            ->setParameter('today', $today)
            ->orderBy('t.dateFin', 'ASC')
            ->getQuery()
            ->getResult();

        
        $past = $em->getRepository(Traitement::class)
            ->createQueryBuilder('t')
            ->join('t.consultation', 'c')
            ->where('c.patient = :p')
            ->andWhere('t.dateFin < :today')
            ->setParameter('p', $user)
            ->setParameter('today', $today)
            ->orderBy('t.dateFin', 'DESC')
            ->getQuery()
            ->getResult();

        return $this->render('traitement/patient_traitements.html.twig', [
            'ongoing' => $ongoing,
            'past' => $past,
        ]);
    }
}
