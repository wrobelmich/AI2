<?php

namespace App\Controller;

use App\Form\ExternalAPIType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\HttpClient\Exception\ExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class ExternalAPIController extends AbstractController
{
    #[Route('/external/api', name: 'app_external_api', methods: ['GET', 'POST'])]
    public function index(Request $request, HttpClientInterface $httpClient): Response
    {
        $form = $this->createForm(ExternalAPIType::class, [
            'latitude' => 53.429,
            'longitude' => 14.553,
        ]);
        $form->handleRequest($request);
        $forecast = null;
        $error = null;

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $apiUrl = sprintf(
                'https://api.open-meteo.com/v1/forecast?latitude=%s&longitude=%s'
                . '&daily=temperature_2m_max,temperature_2m_min,precipitation_sum&timezone=UTC',
                $data['latitude'],
                $data['longitude'],
            );

            try {
                $forecast = $httpClient->request('GET', $apiUrl, [
                    'timeout' => 10,
                    'max_duration' => 15,
                ])->toArray();
            } catch (ExceptionInterface $exception) {
                $error = 'Nie udało się pobrać prognozy. Spróbuj ponownie później.';
            }
        }

        return $this->render('external_api/index.html.twig', [
            'form' => $form,
            'forecast' => $forecast,
            'error' => $error,
        ]);
    }
}

