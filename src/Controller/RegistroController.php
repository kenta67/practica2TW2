<?php

namespace App\Controller;

use App\Entity\Contacto;
use App\Form\ContactoType;
use App\Repository\ContactoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\RedirectResponse;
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

            $this->addFlash('success', ' Registro guardado correctamente (Formulario 1)');
            return $this->redirectToRoute('lista1');
        }

        return $this->render('registro/formulario1.html.twig', [
            'form' => $form->createView(),
        ]);
    }


    #[Route('/', name: 'home')]
    public function home(): RedirectResponse
    {
        return $this->redirectToRoute('lista1');
    }

    // LISTA 1 
    #[Route('/lista1', name: 'lista1')]
    public function lista1(ContactoRepository $repo): Response
    {
        return $this->render('registro/lista1.html.twig', [
            'contactos' => $repo->findAll(),
        ]);
    }

    // EDITAR CONTACTO
    #[Route('/contacto/{id}/editar', name: 'editar_contacto')]
    public function editarContacto(int $id, ContactoRepository $repo, Request $request, EntityManagerInterface $em): Response
    {
        $contacto = $repo->find($id);
        
        if (!$contacto) {
            throw $this->createNotFoundException('El contacto no existe');
        }

        $form = $this->createForm(ContactoType::class, $contacto);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Contacto actualizado correctamente');
            return $this->redirectToRoute('lista1');
        }

        return $this->render('registro/editar.html.twig', [
            'form' => $form->createView(),
            'contacto' => $contacto,
        ]);
    }

    // ELIMINAR CONTACTO
    #[Route('/contacto/{id}/eliminar', name: 'eliminar_contacto', methods: ['POST'])]
    public function eliminarContacto(int $id, ContactoRepository $repo, EntityManagerInterface $em, Request $request): Response
    {
        $contacto = $repo->find($id);
        
        if (!$contacto) {
            throw $this->createNotFoundException('El contacto no existe');
        }

        // Verificar token CSRF
        $token = $request->request->get('_token');
        if (!$this->isCsrfTokenValid('delete' . $id, $token)) {
            $this->addFlash('error', 'Token de seguridad inválido');
            return $this->redirectToRoute('lista1');
        }

        $em->remove($contacto);
        $em->flush();

        $this->addFlash('success', 'Contacto eliminado correctamente');
        return $this->redirectToRoute('lista1');
    }

}