# 🚀 Módulo Custom Events - Prueba Técnica para Móvil Éxito

Este módulo de Drupal 10/11 gestiona la inscripción de usuarios a eventos dinámicos, integrando servicios externos, bases de datos personalizadas y una interfaz de usuario moderna basada en la línea gráfica de **Móvil Éxito**.

## 🌟 Características Principales

* **Gestión de Eventos:** Tipo de contenido personalizado (`evento`) con campos de Fecha y País.
* **Integración con API Externa:** Consumo de la API de [RestCountries](https://restcountries.com/) para poblar dinámicamente los listados de países mediante un Servicio de Drupal.
* **Formulario de Inscripción AJAX:** Registro de usuarios sin recarga de página, mejorando la experiencia de usuario (UX).
* **Persistencia Personalizada:** Uso de la API de Base de Datos de Drupal para almacenar inscripciones en una tabla propia (`custom_events_registration`).
* **Frontend con Twig:** Listado de eventos con diseño responsive, colores corporativos (#0056b3 y #ffcc00) y conteo de inscritos en tiempo real.

## 🛠️ Requisitos Técnicos

* Drupal 10 o 11.
* PHP 8.1 o superior.
* Módulos `serialization` y `http_client` (núcleo de Drupal) activos.

## 📦 Instalación

1. Copie la carpeta `custom_events` en el directorio `/modules/custom/` de su instalación de Drupal.
2. Active el módulo vía Drush: `drush en custom_events` o desde la interfaz administrativa.
3. **Importante:** Al activar el módulo, se creará automáticamente la tabla en la base de datos necesaria para las inscripciones mediante el archivo `.install`.

## ⚙️ Configuración del Tipo de Contenido

Para que el listado funcione correctamente, asegúrese de tener creado el tipo de contenido **Evento**:
1. Vaya a `Estructura > Tipos de contenido`.
2. El nombre de máquina (Machine name) debe ser `evento`.
3. Debe contener los siguientes campos:
   * `body`: Etiquetado como "Descripción".
   * `field_fecha`: Tipo Fecha (Date).
   * `field_pais`: Tipo Texto o Lista (Texto).

## 🔗 Rutas del Proyecto

* **Listado de Eventos:** `/eventos`
* **Formulario de Inscripción:** `/inscripcion/{node}`
* **Reporte de Inscritos:** `/admin/reporte-inscritos` (Acceso restringido a administradores).

## 🧠 Decisiones de Arquitectura

* **Servicios e Inyección de Dependencias:** Se implementó `CountryService` para centralizar las peticiones HTTP, siguiendo las mejores prácticas de desacoplamiento de Drupal.
* **Abstracción de Base de Datos:** Se utilizó la Schema API (`.install`) para definir una tabla propia, garantizando que el módulo sea portable y limpie sus datos al ser desinstalado.
* **Seguridad:** Todas las consultas a la base de datos utilizan la API de abstracción de Drupal para prevenir inyecciones SQL y validación de datos del lado del servidor.
* **Rendimiento:** Se optimizó el conteo de inscritos mediante consultas directas a la tabla personalizada para evitar la carga innecesaria de entidades completas.

---
**Desarrollado por:** Daniel Pulgarín  
**Fecha:** Marzo 2026