<?php

namespace App\Controller;

use App\Entity\Ordonnance;
use App\Entity\Consultation;
use Doctrine\ORM\EntityManagerInterface;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class OrdonnanceController extends AbstractController
{
    #[Route('/consults/{id}/ordonnance/generate', name: 'ordonnance_generate')]
    public function generate(Consultation $consultation, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        if (
            !$this->isGranted('ROLE_ADMIN') &&
            $consultation->getMedecin() !== $user
        ) {
            throw $this->createAccessDeniedException();
        }

        $patient = $consultation->getPatient();
        $medecin = $consultation->getMedecin();
        $traitements = $consultation->getTraitements();

        // 1) Générer le HTML
        $html = $this->renderView('ordonnance/pdf.html.twig', [
            'consultation' => $consultation,
            'patient' => $patient,
            'medecin' => $medecin,
            'traitements' => $traitements,
        ]);

        // 2) Configurer Dompdf
        $options = new Options();
        $options->set('defaultFont', 'Arial');
        $dompdf = new Dompdf($options);

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

       
        $filename = 'ordonnance_'.$consultation->getId().'_'.time().'.pdf';
        $pdfPath = '/ordonnances/'.$filename;

        file_put_contents(
            $this->getParameter('kernel.project_dir').'/public'.$pdfPath,
            $dompdf->output()
        );

        $ordonnance = new Ordonnance();
        $ordonnance->setConsultation($consultation);
        $ordonnance->setPatient($patient);
        $ordonnance->setMedecin($medecin);
        $ordonnance->setDateGeneration(new \DateTime());
        $ordonnance->setPdfPath($pdfPath);

        $ordonnance->setIsRead(false);

        $em->persist($ordonnance);
        $em->flush();

        return $this->redirectToRoute('ordonnance_show', [
            'id' => $ordonnance->getId(),
        ]);
    }

    #[Route('/ordonnances/{id}', name: 'ordonnance_show')]
    public function show(Ordonnance $ordonnance, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        if (
            !$this->isGranted('ROLE_ADMIN') &&
            $ordonnance->getPatient() !== $user &&
            $ordonnance->getMedecin() !== $user
        ) {
            throw $this->createAccessDeniedException();
        }

        // 🔥 Si le patient ouvre → marquer comme lue
        if ($this->isGranted('ROLE_PATIENT') && !$ordonnance->isRead()) {
            $ordonnance->setIsRead(true);
            $em->flush();
        }

        return $this->render('ordonnance/show.html.twig', [
            'ordonnance' => $ordonnance,
        ]);
    }

    #[Route('/ordonnances/{id}/download', name: 'ordonnance_download')]
    public function download(Ordonnance $ordonnance, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

       
        if (
            !$this->isGranted('ROLE_ADMIN') &&
            $ordonnance->getPatient() !== $user &&
            $ordonnance->getMedecin() !== $user
        ) {
            throw $this->createAccessDeniedException();
        }

        if ($this->isGranted('ROLE_PATIENT') && !$ordonnance->isRead()) {
            $ordonnance->setIsRead(true);
            $em->flush();
        }

        $filePath = $this->getParameter('kernel.project_dir') . '/public' . $ordonnance->getPdfPath();

        return $this->file($filePath);
    }

  
    #[Route('/ordonnances/{id}/mark-read', name: 'ordonnance_mark_read')]
    public function markRead(Ordonnance $ordonnance, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

      
        if (
            !$this->isGranted('ROLE_ADMIN') &&
            $ordonnance->getPatient() !== $user
        ) {
            throw $this->createAccessDeniedException();
        }

        if (!$ordonnance->isRead()) {
            $ordonnance->setIsRead(true);
            $em->flush();
        }

        return $this->redirectToRoute('ordonnance_show', [
            'id' => $ordonnance->getId(),
        ]);
    }

  
    #[Route('/patient/ordonnances', name: 'patient_ordonnances')]
    public function patientOrdonnances(EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        if (!$this->isGranted('ROLE_PATIENT')) {
            throw $this->createAccessDeniedException();
        }

        $ordonnances = $em->getRepository(Ordonnance::class)
            ->findBy(['patient' => $user], ['dateGeneration' => 'DESC']);

        return $this->render('ordonnance/patient_list.html.twig', [
            'ordonnances' => $ordonnances,
        ]);
    }
}
