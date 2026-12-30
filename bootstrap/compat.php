<?php

if (!defined('MB_OVERLOAD_STRING')) {
	define('MB_OVERLOAD_STRING', 2);
}

if (!function_exists('mcrypt_encrypt')) {
	define('MCRYPT_RIJNDAEL_128', 'rijndael-128');
	define('MCRYPT_MODE_CBC', 'cbc');
	define('MCRYPT_DEV_URANDOM', 1);
	define('MCRYPT_DEV_RANDOM', 2);
	define('MCRYPT_RAND', 0);

	function javuni_mcrypt_openssl_cipher($cipher, $mode, $keyLength = 16)
	{
		if ($cipher !== MCRYPT_RIJNDAEL_128 || $mode !== MCRYPT_MODE_CBC) {
			throw new RuntimeException('Only Rijndael-128 in CBC mode is supported.');
		}

		$keySizes = array(16 => 128, 24 => 192, 32 => 256);
		if (!isset($keySizes[$keyLength])) {
			throw new RuntimeException('Rijndael-128 requires a 16, 24, or 32 byte key.');
		}

		return 'aes-'.$keySizes[$keyLength].'-cbc';
	}

	function mcrypt_create_iv($size, $source = MCRYPT_DEV_URANDOM)
	{
		if ($size < 1) {
			throw new InvalidArgumentException('The IV size must be positive.');
		}

		return random_bytes($size);
	}

	function mcrypt_get_iv_size($cipher, $mode)
	{
		return openssl_cipher_iv_length(javuni_mcrypt_openssl_cipher($cipher, $mode));
	}

	function mcrypt_encrypt($cipher, $key, $data, $mode, $iv)
	{
		$opensslCipher = javuni_mcrypt_openssl_cipher($cipher, $mode, strlen($key));
		$encrypted = openssl_encrypt($data, $opensslCipher, $key, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, $iv);

		if ($encrypted === false) {
			throw new RuntimeException('OpenSSL could not encrypt the value.');
		}

		return $encrypted;
	}

	function mcrypt_decrypt($cipher, $key, $data, $mode, $iv)
	{
		$opensslCipher = javuni_mcrypt_openssl_cipher($cipher, $mode, strlen($key));
		$decrypted = openssl_decrypt($data, $opensslCipher, $key, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, $iv);

		if ($decrypted === false) {
			throw new RuntimeException('OpenSSL could not decrypt the value.');
		}

		return $decrypted;
	}
}
