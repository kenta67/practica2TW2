<?php

namespace App\Controller;

use App\Entity\Contacto;
use App\Form\ContactoType;
use App\Repository\ContactoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class RegistroController extends AbstractController
{
    //  FORMULARIO 1 
    #[Route('/formulario1', name: 'formulario1')]
    public function formulario1(Request $request, EntityManagerInterface $em): Response
    {
        $contacto = new Contacto();
        $form = $this->createForm(ContactoType::class, $contacto);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($contacto);
            $em->flush();

            $this->addFlash('success', '✅ Registro guardado correctamente (Formulario 1)');
            return $this->redirectToRoute('lista1');
        }

        return $this->render('registro/formulario1.html.twig', [
            'form' => $form,
        ]);
    }


    // LISTA 1 
    #[Route('/lista1', name: 'lista1')]
    public function lista1(ContactoRepository $repo): Response
    {
        return $this->render('registro/lista1.html.twig', [
            'contactos' => $repo->findAll(),
        ]);
    }

}