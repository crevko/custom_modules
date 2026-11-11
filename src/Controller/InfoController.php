<?php

namespace Drupal\custom_modules\Controller;

use Drupal\Core\Controller\ControllerBase;

/**
 * Zdieľaná stránka „Info o module“ pre všetky vlastné moduly.
 *
 * Routa modulu odovzdá v defaults `modul: <machine_name>`, text sa číta
 * z <modul>/info/info.html (úprava textu = len `drush cr`, bez zásahu do PHP).
 */
class InfoController extends ControllerBase {

  public function info(string $modul): array {
    $html = '';
    if ($this->moduleHandler()->moduleExists($modul)) {
      $path = \Drupal::service('extension.list.module')->getPath($modul) . '/info/info.html';
      if (is_readable($path)) {
        $html = file_get_contents($path);
      }
    }
    if ($html === '') {
      $html = '<p>' . $this->t('Súbor info/info.html chýba.') . '</p>';
    }
    return ['#markup' => $html, '#cache' => ['max-age' => 0]];
  }

}
