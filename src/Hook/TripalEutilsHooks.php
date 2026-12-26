<?php

namespace Drupal\tripal_chado\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;

/**
 * Hook implementations for the Tripal Eutils module.
 */
class TripalEutilsHooks {

  use StringTranslationTrait;

  /**
   * Implements hook_help().
   */
  #[Hook('help')]
  public function help($route_name, RouteMatchInterface $route_match): string|array|null {
    switch ($route_name) {
      // Main module help for the tripal_chado module.
      case 'help.page.tripal_chado':
        $output = '<h3>' . $this->t('About') . '</h3>';
        $output .= '<p>' . $this->t('This module connects to the NCBI EUtils API to load in accessions for the Assembly, BioProject, and BioSample databases. Primary, as well as linked, records are loaded into Chado..') . '</p>';
        return ['#markup' => $output];
    }
    return NULL;
  }

/**
 * Implements hook_schema()
 */
#[Hook('schema')]
function schema() {

  // This table is not currently used. It would allow admins to use custom
  // cvterms when loading in properties. However, for now we want to limit this.
  $schema['tripal_eutils_tag_dictionary'] = [
    'table' => 'tripal_eutils_tag_dictionary',
    'description' => 'Stores all attribute tags encountered and their mappings',
    'fields' => [
      'id' => [
        'type' => 'serial',
        'unsigned' => TRUE,
        'not null' => TRUE,
      ],
      'tag' => [
        'type' => 'varchar',
        'length' => 255,
        'not null' => TRUE,
        'description' => 'The XML tag name.',
      ],
      'type' => [
        'description' => 'NCBI database type.',
        'type' => 'varchar',
        'length' => 60,
        'not null' => TRUE,
      ],
      'status' => [
        'description' => 'assigned, unassigned, ignored',
        'type' => 'varchar',
        'length' => 60,
        'not null' => TRUE,
      ],

      'cvterm_id' => [
        'description' => 'The cvterm this tag is mapped to.',
        'type' => 'int',
        'not null' => FALSE,
      ],
    ],
    'primary key' => [
      'id',
    ],
  ];

  // @todo because this table is unused, we won't install it, but
  // leave the definition here for possible future use.
  $schema = [];
  return $schema;
  }

}
