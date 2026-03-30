<?php

namespace Drupal\custom_events\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\Core\Database\Connection;

class RegistrationReportController extends ControllerBase {

  protected $database;

  public function __construct(Connection $database) {
    $this->database = $database;
  }

  public static function create(ContainerInterface $container) {
    return new static($container->get('database'));
  }

  public function viewReport() {
  $query = $this->database->select('custom_events_registration', 'cer')
    ->fields('cer', ['id', 'event_id', 'nombre', 'email', 'fecha_registro'])
    ->execute();

  $rows = [];
  foreach ($query as $record) {
    $rows[] = [
      $record->id,
      $record->event_id,
      $record->nombre, 
      $record->email,  
      \Drupal::service('date.formatter')->format($record->fecha_registro, 'short'),
    ];
  }

  $header = [
    $this->t('ID'),
    $this->t('ID Evento'),
    $this->t('Nombre'),
    $this->t('Email'),
    $this->t('Fecha'),
  ];

  return [
    '#type' => 'table',
    '#header' => $header,
    '#rows' => $rows,
    '#empty' => $this->t('No hay inscritos todavía.'),
  ];
}
}