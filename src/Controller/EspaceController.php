<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Constraints\Regex;

final class EspaceController extends AbstractController
{
    #[Route('/espace', name: 'app_espace')]
    public function index(): Response
    {
        return $this->render('espace/index.html.twig', [
            'controller_name' => 'EspaceController',
        ]);
    }
    
    /**
     * @Route("/espace/new", name="new_espace")
     */
    public function new(Request $request)
    {
        $form = $this->createFormBuilder()->add('nomE', TextType::class,
            ['required' => true,
                'constraints' => [new Regex([
                    'pattern' => '/^[a-zA-Z]{3}[a-zA-Z]*$/',
                    'match' => true,
                    'message' => "Erreur de saisie,{{value}} n'est pas une valeur correcte.",
                ])],
            ])->getForm();
            $form->handleRequest($request);
            if ($form->isSubmitted() && $form->isValid())
            {
                $unEspace = new Espace();
                $unEspace->setNomE($form->get("nomE")->getData());
                $entityManager = $this->getDoctrine()->getManager();
                $entityManager->persist($unEspace);
                $entityManager->flush();
                return $this->redirectToRoute('detail_espace', array('id' =>$unEspace->getId()));
            }
            return $this->render('espace/new.html.twig', array('form' => $form->createView(),));
    }
    
    
}
