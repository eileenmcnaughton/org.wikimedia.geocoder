<?php
/**
 * Created by IntelliJ IDEA.
 * User: emcnaughton
 * Date: 1/19/18
 * Time: 4:33 PM
 */

return [
  [
    'name' => 'open_street_maps',
    'entity' => 'Geocoder',
    'update' => 'never',
    'params' => [
      'version' => 3,
      'name' => 'open_street_maps',
      'title' => 'Nominatim (OpenStreetMap)',
      'class' => 'Nominatim\Nominatim',
      'datafill_response_fields' => ["city", "state_province_id", "county_id"],
      'url' => 'https://nominatim.openstreetmap.org',
      'is_active' => FALSE,
      'weight' => 1,
    ],
    'metadata' => [
      'argument' => ['geocoder.url', 'server.User-Agent:CiviCRM on ' . CIVICRM_UF_BASEURL, 'server.Referrer'],
      'required_config_fields' => ['url'],
      'is_enabled_on_install' => TRUE,
    ],
  ]
];
