<?php

namespace Drupal\shs_media\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\StringTranslation\StringTranslationTrait;

/**
 * Hook implementations for shs_media.
 */
class ShsMediaHooks {
  use StringTranslationTrait;
  /**
   * @file
   * Main functions and methods for the "Simple hierarchical select: Media" module.
   */

  /**
   * Implements hook_views_data_alter().
   */
  #[Hook('views_data_alter')]
  public function viewsDataAlter(&$data) {
    $data['media_field_data']['term_shs_media_tid_depth'] = [
          'help' => $this->t('Display media if it has the selected taxonomy terms, or children of the selected terms.'),
          'real field' => 'mid',
          'filter' => [
              'title' => $this->t('Media has taxonomy term ID (with depth) - shs'),
              'id' => 'shs_media_taxonomy_index_tid_depth',
          ],
      ];
  }

}
