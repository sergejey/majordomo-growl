<?php

$dictionary = array(
	'GROWL_HOST' => 'Хост службы Growl:',
	'GROWL_PASSWORD' => 'Пароль службы Growl:',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
