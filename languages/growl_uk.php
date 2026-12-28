<?php

$dictionary = array(
	'GROWL_HOST' => 'Хост служби Growl:',
	'GROWL_PASSWORD' => 'Пароль служби Growl:',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
