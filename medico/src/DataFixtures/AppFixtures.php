<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Entity\Consultation;
use App\Entity\Traitement;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $hasher;

    public function __construct(UserPasswordHasherInterface $hasher)
    {
        $this->hasher = $hasher;
    }

    public function load(ObjectManager $manager): void
    {

        $admin = new User();
        $admin->setEmail('admin@medico.fr');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->hasher->hashPassword($admin, 'admin123'));
        $admin->setSsn('000000000000001');
        $admin->setNom('Admin');
        $admin->setPrenom('Super');
        $admin->setGenre('M');
        $manager->persist($admin);


        $patients = [];
        for ($i = 1; $i <= 5; $i++) {
            $p = new User();
            $p->setEmail("patient$i@medico.fr");
            $p->setRoles(['ROLE_PATIENT']);
            $p->setPassword($this->hasher->hashPassword($p, 'patient123'));
            $p->setSsn('10000000000000' . $i);
            $p->setNom("NomPatient$i");
            $p->setPrenom("PrenomPatient$i");
            $p->setGenre('F');
            $manager->persist($p);
            $patients[] = $p;
        }


        $medecins = [];
        for ($i = 1; $i <= 3; $i++) {
            $m = new User();
            $m->setEmail("medecin$i@medico.fr");
            $m->setRoles(['ROLE_MED']);
            $m->setPassword($this->hasher->hashPassword($m, 'med123'));
            $m->setSsn('20000000000000' . $i);
            $m->setNom("NomMedecin$i");
            $m->setPrenom("PrenomMedecin$i");
            $m->setGenre('M');
            $manager->persist($m);
            $medecins[] = $m;
        }

     
        foreach ($medecins as $index => $medecin) {
            for ($c = 1; $c <= 20; $c++) {
                $consult = new Consultation();
                $consult->setAge(rand(20, 80));
                $consult->setDescription("Consultation $c du médecin " . ($index + 1));
                $randomDays = rand(0, 1825);
                $date = (new \DateTime())->modify("-$randomDays days");
                $consult->setDate($date);

                $consult->setMedecin($medecin);
                $consult->setPatient($patients[array_rand($patients)]);

                $manager->persist($consult);

                // -------------------------
                // 5) TRAITEMENTS (2 par consultation)
                // -------------------------
                for ($t = 1; $t <= 2; $t++) {
                    $trait = new Traitement();
                    $trait->setMedicament("Médicament $t");
                    $trait->setQuantite(rand(1, 3));
                    $trait->setContenant("Boîte");
                    $trait->setDuree(rand(3, 10));
                    $trait->setPosologie("1 fois par jour");
                    $trait->setConsultation($consult);

                    $manager->persist($trait);
                }
            }
        }

        $manager->flush();
    }
}