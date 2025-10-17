<?php

namespace App\Controller;
use App\Entity\UsineMayssemSallah;
use App\Form\AddEditUsineType;
use App\Repository\UsineMayssemSallahRepository; 
use Doctrine\ORM\EntityManagerInterface;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class UsineMayssemSallahController extends AbstractController
{
     public $usines = array(
        array('id' => 1, 'mayssem' => 'xx', 'nbmateriel' => 44, 'dateProduction' => '2025-11-04', 'statut' => true),
        array('id' => 2, 'moka' => 'yy', 'nbmateriel' => 444, 'dateProduction' => '2025-11-05', 'statut' => false),
        array('id' => 3, 'ranim' => 'zz', 'nbmateriel' => 4444, 'dateProduction' => '2025-11-06', 'statut' => true),
    );

    #[Route('/usine', name: 'app_usine_mayssem_sallah')]
    public function index(): Response
    {
        return $this->render('usine_mayssem_sallah/index.html.twig', [
            'controller_name' => 'UsineMayssemSallahController',
        ]);
    }

    
     #[Route('/usine/list', name:'app_usine_mayssem_sallah_list')]
    public function usineList(UsineMayssemSallahRepository $usineRepository): Response
    {
          $usines = $usineRepository->findAll();
        return $this->render('usine_mayssem_sallah/list.html.twig', [
            'usines' => $usines,
        ]);
    }



    #[Route('/usine/details/{id}', name:'app_usine_mayssem_sallah_details')]
    public function usineDetails($id, UsineMayssemSallahRepository $usineRepository): Response
    {
        $usine = $usineRepository->find($id);
        
        if (!$usine) {
             throw $this->createNotFoundException('No Usine found for id ' . $id);
        }

        return $this->render('usine_mayssem_sallah/details.html.twig',[
            'title' => 'Usine Details',
            'usine' => $usine,
        ]);
    }


   #[Route('/usine/search/{nom}', name:'app_usine_mayssem_sallah_search')]
    public function usineSearch($nom, UsineMayssemSallahRepository $usineRepository): Response
    {
        // Assuming you've added a findOneByNom() method to your UsineMayssemSallahRepository
        // or a similar custom query, if not, you can use:
        // $usine = $usineRepository->findOneBy(['nom' => $nom]);
        
        $usine = $usineRepository->findOneBy(['nom' => $nom]); 

        return $this->render('usine_mayssem_sallah/details.html.twig',[
            'title'=> 'Search Result',
            'usine' => $usine,
        ]);
    }

    #[Route('/usine/add', name:'app_usine_mayssem_sallah_add')]
    public function usineAdd(EntityManagerInterface $em): Response
    {
         $usine = new UsineMayssemSallah();
        $usine->setNom('Usine Example');
        $usine->setNbmateriel(500);
        $usine->setDateProduction(new DateTime('now'));
        $usine->setStatut(true);

        $em->persist($usine);
        $em->flush();
        
        dd($usine);
    }

   #[Route('/usine/create', name:'app_usine_mayssem_sallah_create')]
    public function usineCreate(Request $request, EntityManagerInterface $em): Response
    {
        $usine = new UsineMayssemSallah();
       $form = $this->createForm(AddEditUsineType::class, $usine); 
        $form->handleRequest($request);
        
        if($form->isSubmitted() && $form->isValid()){
           $em->persist($usine);
           $em->flush();
           return $this->redirectToRoute('app_usine_mayssem_sallah_list');
        }
        
        return $this->render('usine_mayssem_sallah/form.html.twig', [
            'title'=> 'Create Usine',
            'form' => $form->createView() 
        ]);
    }


    #[Route('/usine/update/{id}', name:'app_usine_mayssem_sallah_update')]
    public function usineUpdate($id, Request $request, EntityManagerInterface $em, UsineMayssemSallahRepository $usineRepository): Response
    {
         $usine = $usineRepository->find($id);

        if (!$usine) {
            throw $this->createNotFoundException('No Usine found for id ' . $id);
        }

          $form = $this->createForm(AddEditUsineType::class, $usine);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()){
           $em->flush(); 
           return $this->redirectToRoute('app_usine_mayssem_sallah_list');
        }

        return $this->render('usine_mayssem_sallah/form.html.twig', [
            'title'=> 'Update Usine',
            'form' => $form->createView()
        ]);
    }


     #[Route('/usine/edit/{id}', name:'app_usine_mayssem_sallah_edit')]
    public function usineEdit($id, EntityManagerInterface $em, UsineMayssemSallahRepository $usineRepository): Response
    {
       $usine = $usineRepository->find($id);

        if (!$usine) {
            throw $this->createNotFoundException('No Usine found for id ' . $id);
        }

       $usine->setNbmateriel(999); 
        
       $em->flush();
     
        dd($usine);
    }


   #[Route('/usine/delete/{id}', name:'app_usine_mayssem_sallah_delete')]
    public function usineDelete($id, EntityManagerInterface $em, UsineMayssemSallahRepository $usineRepository): Response
    {
        $usine = $usineRepository->find($id);
        if (!$usine) {
            return $this->redirectToRoute('app_usine_mayssem_sallah_list');
        }
         $em->remove($usine);
        $em->flush();
          return $this->redirectToRoute('app_usine_mayssem_sallah_list');
    }

}
