<?php
defined('VERCEL_CI_FRONT_CONTROLLER') OR define('VERCEL_CI_FRONT_CONTROLLER', TRUE);

chdir(dirname(__DIR__));

require dirname(__DIR__).'/index.php';
