<?php

namespace Drupal\custom_events\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\custom_events\Service\CountryService;
use Drupal\Core\Database\Connection;
use Drupal\Component\Datetime\TimeInterface;
use Drupal\node\NodeInterface;

/**
 * Formulario de inscripción a eventos.
 */
class RegistrationForm extends FormBase {

  protected $countryService;
  protected $database;
  protected $time;

  public function __construct(CountryService $country_service, Connection $database, TimeInterface $time) {
    $this->countryService = $country_service;
    $this->database = $database;
    $this->time = $time;
  }

  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('custom_events.country_service'),
      $container->get('database'),
      $container->get('datetime.time')
    );
  }

  public function getFormId() {
    return 'custom_registration_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state, $node = NULL) {
    
    if (!$node instanceof NodeInterface) {
      $node = \Drupal::routeMatch()->getParameter('node');
    }

    $countries = $this->countryService->getCountries();

    $form['message_container'] = [
      '#type' => 'container',
      '#attributes' => ['id' => 'registration-form-message'],
    ];

    
    if ($node instanceof NodeInterface) {
      $event_id = $node->id();
      $event_title = $node->getTitle();

      $form['event_info'] = [
        '#markup' => '<h2 style="color: #0056b3;">' . $this->t('Inscripción a: @title', ['@title' => $event_title]) . '</h2>',
      ];
    } else {
      $event_id = 0;
    }

    $form['nombre'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Nombre completo'),
      '#required' => TRUE,
    ];

    $form['email'] = [
      '#type' => 'email',
      '#title' => $this->t('Correo electrónico'),
      '#required' => TRUE,
    ];

    $form['pais'] = [
      '#type' => 'select',
      '#title' => $this->t('País de residencia'),
      '#options' => $countries,
      '#empty_option' => $this->t('- Seleccione un país -'),
      '#required' => TRUE,
    ];

    $form['event_id'] = [
      '#type' => 'hidden',
      '#value' => $event_id,
    ];

    $form['actions']['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('INSCRIBIRME AHORA'),
      '#attributes' => [
        'style' => 'background-color: #ffcc00; color: #0056b3; font-weight: bold; border: 2px solid #0056b3; padding: 10px 25px; border-radius: 5px;',
      ],
      '#ajax' => [
        'callback' => '::ajaxSubmitCallback',
        'wrapper' => 'registration-form-message',
      ],
    ];

    return $form;
  }

  public function ajaxSubmitCallback(array &$form, FormStateInterface $form_state) {
    
    if ($form_state->hasAnyErrors()) {
      return $form;
    }
    
    return $form['message_container'];
  }

  public function validateForm(array &$form, FormStateInterface $form_state) {
    $email = $form_state->getValue('email');
    $event_id = $form_state->getValue('event_id');

    $query = $this->database->select('custom_events_registration', 'cer')
      ->fields('cer', ['id'])
      ->condition('email', $email)
      ->condition('event_id', $event_id)
      ->execute();

    if ($query->fetchField()) {
      $form_state->setErrorByName('email', $this->t('Ya estás inscrito en este evento con este correo.'));
    }
  }

  public function submitForm(array &$form, FormStateInterface $form_state) {
    // Guardamos en la tabla
    $this->database->insert('custom_events_registration')
      ->fields([
        'nombre' => $form_state->getValue('nombre'),
        'email' => $form_state->getValue('email'),
        'pais' => $form_state->getValue('pais'),
        'event_id' => $form_state->getValue('event_id'),
        'fecha_registro' => $this->time->getRequestTime(),
      ])
      ->execute();

    $mensaje = '<div style="background-color: #0056b3; color: white; padding: 20px; border-radius: 8px; text-align: center;">';
    $mensaje .= '<h2>' . $this->t('¡Registro Exitoso!') . '</h2>';
    $mensaje .= '<p>' . $this->t('Gracias @nombre, tu cupo está reservado.', ['@nombre' => $form_state->getValue('nombre')]) . '</p>';
    $mensaje .= '</div>';

    $form['message_container']['#markup'] = $mensaje;
    
    
    $form['nombre']['#access'] = FALSE;
    $form['email']['#access'] = FALSE;
    $form['pais']['#access'] = FALSE;
    $form['actions']['submit']['#access'] = FALSE;
  }
}