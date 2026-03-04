<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

#[Route('/admin')]
class AdminController extends AbstractController
{
    #[Route('/utilisateurs', name: 'admin_users')]
    public function users(Request $request, EntityManagerInterface $em): Response
    {
        if (! $this->isGranted('ROLE_ADMIN')) {
            throw new AccessDeniedHttpException('Accès refusé.');
        }

      
        $search = trim($request->query->get('search', ''));

      
        $users = $em->getRepository(User::class)->findBy([], ['nom' => 'ASC']);

      
        if ($search !== '') {
            $s = strtolower($search);

            $users = array_filter($users, function ($u) use ($s) {
                return str_contains(strtolower($u->getNom()), $s)
                    || str_contains(strtolower($u->getPrenom()), $s)
                    || str_contains(strtolower($u->getEmail()), $s)
                    || str_contains(strtolower($u->getSsn()), $s);
            });
        }
        
        $medecins = [];
        $patients = [];

        foreach ($users as $u) {
            $roles = $u->getRoles();

            if (in_array('ROLE_MED', $roles)) {
                $medecins[] = $u;
            }

            if (in_array('ROLE_PATIENT', $roles)) {
                $patients[] = $u;
            }
        }

        return $this->render('admin/users.html.twig', [
            'medecins' => $medecins,
            'patients' => $patients,
            'search' => $search,
        ]);
    }
}
