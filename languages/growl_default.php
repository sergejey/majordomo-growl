<?php

$dictionary = array(
	'GROWL_HOST' => 'Growl Service Host:',
	'GROWL_PASSWORD' => 'Growl Service Password:',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
