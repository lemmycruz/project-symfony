<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Status;
use App\Entity\Responsable;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        // Catégories
        $categories = [];

        foreach ([
            'Incident',
            'Panne',
            'Evolution',
            'Anomalie',
            'Information'
        ] as $name) {

            $category = new Category();
            $category->setName($name);

            $manager->persist($category);
            $categories[] = $category;
        }


        // Statuts
        $statuses = [];

        foreach ([
            'Nouveau',
            'Ouvert',
            'Résolu',
            'Fermé'
        ] as $name) {

            $status = new Status();
            $status->setName($name);

            $manager->persist($status);
            $statuses[] = $status;
        }


        // Responsables
        $responsable = new Responsable();
        $responsable
            ->setFirstname('Jean')
            ->setLastname('Dupont')
            ->setEmail('jean.dupont@agence.fr');

        $manager->persist($responsable);


        // Administrateur
        $admin = new User();

        $admin
            ->setEmail('admin@agence.fr')
            ->setRoles(['ROLE_ADMIN']);

        $admin->setPassword(
            $this->passwordHasher->hashPassword(
                $admin,
                'Admin123!'
            )
        );

        $manager->persist($admin);


        // Personnel agence
        $staff = new User();

        $staff
            ->setEmail('agent@agence.fr')
            ->setRoles(['ROLE_STAFF']);

        $staff->setPassword(
            $this->passwordHasher->hashPassword(
                $staff,
                'Agent123!'
            )
        );

        $manager->persist($staff);


        $manager->flush();
    }
}
