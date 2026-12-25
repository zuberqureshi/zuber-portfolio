<?php
/**
 * Copy to db-config.php and fill Husnex MySQL credentials.
 * db-config.php is blocked from the web via .htaccess.
 */
return [
  'host' => '127.0.0.1',
  'port' => 3306,
  'database' => 'husnex',
  'user' => 'root',
  'password' => '',
  'api_base' => 'https://prod-app-api.husnex.com/v1',
];
