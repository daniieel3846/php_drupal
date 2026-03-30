<?php

namespace Drupal\custom_events\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Database\Connection;

class EventController extends ControllerBase {

  protected $entityTypeManager;
  protected $countryService;
  protected $database;

  
  public function __construct($entity_type_manager, $country_service, $database) {
    $this->entityTypeManager = $entity_type_manager;
    $this->countryService = $country_service;
    $this->database = $database;
  }

  
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('entity_type.manager'),
      $container->get('custom_events.country_service'),
      $container->get('database')
    );
  }

  public function listEvents() {
    $storage = $this->entityTypeManager->getStorage('node');
    $nids = $storage->getQuery()
      ->condition('type', 'evento')
      ->condition('status', 1)
      ->accessCheck(FALSE)
      ->execute();
    
    $nodes = $storage->loadMultiple($nids);
    $events = [];

    foreach ($nodes as $node) {
      $count = $this->database->select('custom_events_registration', 'cer')
        ->condition('event_id', $node->id())
        ->countQuery()
        ->execute()
        ->fetchField();

      $events[] = [
        'id' => $node->id(),
        'title' => $node->getTitle(),
        'descripcion' => $node->get('body')->value, 
        'pais' => $node->get('field_pais')->value,
        'fecha' => $node->get('field_fecha')->value,
        'inscritos' => $count,
      ];
    }

    return [
      '#theme' => 'event_list_template',
      '#events' => $events,
      '#title' => $this->t('Eventos Disponibles - Móvil Éxito'),
      '#cache' => ['max-age' => 0],
    ];
  }
}