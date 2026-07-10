<?php

namespace App\Controller;

use App\Entity\Ticket;
use App\Entity\Status;
use App\Form\TicketType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        Request $request,
        EntityManagerInterface $entityManager
    ): Response
    {
        $ticket = new Ticket();

        $form = $this->createForm(TicketType::class, $ticket);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            // Date d'ouverture automatique
            $ticket->setOpenedAt(new \DateTime());

            // Recherche du statut "Nouveau"
            $status = $entityManager
                ->getRepository(Status::class)
                ->findOneBy(['name' => 'Nouveau']);

            $ticket->setStatus($status);

            $entityManager->persist($ticket);
            $entityManager->flush();

            $this->addFlash(
                'success',
                'Votre ticket a bien été créé.'
            );

            return $this->redirectToRoute('app_home');
        }

        return $this->render('home/index.html.twig', [
            'form' => $form,
        ]);
    }
}
