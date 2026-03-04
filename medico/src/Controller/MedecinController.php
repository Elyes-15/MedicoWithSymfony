<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\Consultation;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

#[Route('/medecin')]
class MedecinController extends AbstractController
{
    #[Route('/patients', name: 'medecin_patients')]
    public function patients(Request $request, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        if (! $this->isGranted('ROLE_ADMIN') && ! $this->isGranted('ROLE_MED')) {
            throw new AccessDeniedHttpException('Accès refusé.');
        }

        
        $search = trim($request->query->get('search', ''));

        
        $patientIds = $em->getRepository(Consultation::class)
            ->createQueryBuilder('c')
            ->select('DISTINCT p.id')
            ->join('c.patient', 'p')
            ->where('c.medecin = :m')
            ->setParameter('m', $user)
            ->orderBy('p.nom', 'ASC')
            ->getQuery()
            ->getSingleColumnResult();

        $patients = [];

        if (!empty($patientIds)) {
            $patients = $em->getRepository(User::class)->findBy(
                ['id' => $patientIds],
                ['nom' => 'ASC']
            );
        }

        
        if ($search !== '') {
            $patients = array_filter($patients, function ($p) use ($search) {
                $s = strtolower($search);
                return str_contains(strtolower($p->getNom()), $s)
                    || str_contains(strtolower($p->getPrenom()), $s)
                    || str_contains(strtolower($p->getSsn()), $s);
            });
        }

        return $this->render('medecin/patients.html.twig', [
            'patients' => $patients,
            'search' => $search,
        ]);
    }
}
