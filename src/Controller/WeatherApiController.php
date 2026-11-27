<?php

namespace App\Controller;

use App\Entity\Forecast;
use App\Service\WeatherUtil;
use Doctrine\DBAL\ParameterType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

final class WeatherApiController extends AbstractController
{
    private $weatherUtil;

    public function __construct(WeatherUtil $weatherUtil)
    {
        $this->weatherUtil = $weatherUtil;
    }

    #[Route('/api/v1/weather', name: 'app_weather_api')]
    public function index(#[MapQueryParameter] string $name,
                          #[MapQueryParameter] string $country,
                          #[MapQueryParameter] string $format,
                          #[MapQueryParameter('twig')] bool $twig = false): Response
    {
        $measurements = $this->weatherUtil->getWeatherForCountryAndCity($country, $name);

        if ($format == 'csv') {
            if ($twig) {
                return $this->render('weather_api/index.csv.twig', [
                    'name' => $name,
                    'country' => $country,
                    'measurements' => $measurements,
                ]);
            }
            $results = [];
            $wartosciNaglowkow = ['name', 'country', 'date', 'celsius', 'fahrenheit'];
            $results[] = implode(',', $wartosciNaglowkow);

            foreach ($measurements as $measurement) {
                $values = [
                    $name,
                    $country,
                    $measurement->getDate()->format('Y-m-d'),
                    $measurement->getTemperature(),
                    $measurement->getFahrenheit()
                ];
                $results[] = implode(',', $values);

            }

            return new Response(
                implode("\n", $results)
            );
        }

        if ($twig) {
            return $this->render('weather_api/index.json.twig', [
                'name' => $name,
                'country' => $country,
                'measurements' => $measurements,
            ]);
        }

        return new JsonResponse([
            'name' => $name,
            'country' => $country,
            'measurements' => array_map(fn(Forecast $m) => [
                'date' => $m->getDate()->format('Y-m-d'),
                'celsius' => $m->getTemperature(),
                'fahrenheit' => $m->getFahrenheit(),
                'cloudiness' => $m->getCloudiness(),
                'humidity' => $m->getHumidity(),
                'precipitation' => $m->getPrecipitation(),
            ], $measurements),
        ]);
    }
}
