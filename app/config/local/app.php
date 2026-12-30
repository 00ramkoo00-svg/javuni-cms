<?php

$keyPath = __DIR__.'/../../storage/app.key';
if (!is_file($keyPath))
{
	$key = bin2hex(random_bytes(16));
	if (file_put_contents($keyPath, $key, LOCK_EX) === false)
	{
		throw new RuntimeException('Unable to create the local application key.');
	}
}

return array(

	/*
	|--------------------------------------------------------------------------
	| Application Debug Mode
	|--------------------------------------------------------------------------
	|
	| When your application is in debug mode, detailed error messages with
	| stack traces will be shown on every error that occurs within your
	| application. If disabled, a simple generic error page is shown.
	|
	*/

	'debug' => true,
	'key' => trim(file_get_contents($keyPath)),

);
