<?php

namespace Drupal\qultural_page\Controller;

use Drupal\Core\Controller\ControllerBase;

/**
 * Controller for the Qultural homepage.
 */
class QulturalPageController extends ControllerBase {

  /**
   * Displays the Qultural homepage.
   */
  public function page() {
    return [
      '#theme' => 'qultural_page',
    ];
  }

}