<?php

namespace Drupal\custom_events\Service;

use GuzzleHttp\ClientInterface;

/**
 * Servicio para obtener países desde la API externa.
 */
class CountryService {

  protected $httpClient;

  public function __construct(ClientInterface $http_client) {
    $this->httpClient = $http_client;
  }

  public function getCountries() {
    try {
      $response = $this->httpClient->request('GET', 'https://restcountries.com/v3.1/all?fields=name');
      $data = json_decode($response->getBody()->getContents(), TRUE);
      
      $countries = [];
      foreach ($data as $country) {
        $name = $country['name']['common'];
        $countries[$name] = $name;
      }
      asort($countries);
      return $countries;
    } catch (\Exception $e) {
      return ['CO' => 'Colombia']; // Fallback por si falla la API
    }
  }
}