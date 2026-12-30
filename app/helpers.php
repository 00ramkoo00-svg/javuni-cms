<?php

function javuni_safe_url($url, $allowMailto = false)
{
	$url = trim((string) $url);
	if ($url === '' || preg_match('/[\x00-\x20\x7f]/', $url))
	{
		return '';
	}

	if ($url[0] === '/' && substr($url, 0, 2) !== '//')
	{
		return $url;
	}

	if ($url[0] === '#')
	{
		return $url;
	}

	$parts = parse_url($url);
	if ($parts === false || !isset($parts['scheme']))
	{
		return '';
	}

	$scheme = strtolower($parts['scheme']);
	$allowed = $allowMailto ? array('http', 'https', 'mailto') : array('http', 'https');

	return in_array($scheme, $allowed, true) ? $url : '';
}

function javuni_is_http_url($url)
{
	if (!is_string($url) || $url === '' || strlen($url) > 2048 || preg_match('/[\x00-\x20\x7f]/', $url))
	{
		return false;
	}

	$parts = parse_url($url);
	if ($parts === false || empty($parts['scheme']) || empty($parts['host']) || isset($parts['user']) || isset($parts['pass']))
	{
		return false;
	}

	$scheme = strtolower($parts['scheme']);
	$host = strtolower(rtrim($parts['host'], '.'));
	$port = isset($parts['port']) ? (int) $parts['port'] : ($scheme === 'https' ? 443 : 80);

	if (!in_array($scheme, array('http', 'https'), true) ||
		($scheme === 'http' && $port !== 80) ||
		($scheme === 'https' && $port !== 443) ||
		preg_match('/(^|\.)((localhost)|(local)|(internal))$/', $host))
	{
		return false;
	}

	if (filter_var($host, FILTER_VALIDATE_IP))
	{
		return filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 | FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false;
	}

	return filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false;
}

function javuni_fetch_url($url, $timeout = 8, $maxBytes = 2097152)
{
	if (!javuni_is_http_url($url))
	{
		throw new RuntimeException('The URL must be a public HTTP or HTTPS address.');
	}

	$parts = parse_url($url);
	$host = strtolower(rtrim($parts['host'], '.'));
	$port = isset($parts['port']) ? (int) $parts['port'] : (strtolower($parts['scheme']) === 'https' ? 443 : 80);
	$resolve = array();

	if (!filter_var($host, FILTER_VALIDATE_IP))
	{
		$addresses = gethostbynamel($host);
		if (!$addresses)
		{
			throw new RuntimeException('The URL host could not be resolved.');
		}

		foreach ($addresses as $address)
		{
			if (filter_var($address, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 | FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false)
			{
				throw new RuntimeException('The URL host resolves to a non-public address.');
			}
		}

		$resolve[] = $parts['host'].':'.$port.':'.implode(',', $addresses);
	}

	$body = '';
	$tooLarge = false;
	$timeout = max(1, min((int) $timeout, 15));
	$maxBytes = max(1, (int) $maxBytes);
	$curl = curl_init($url);
	curl_setopt_array($curl, array(
		CURLOPT_CONNECTTIMEOUT => min(3, $timeout),
		CURLOPT_FOLLOWLOCATION => false,
		CURLOPT_MAXREDIRS => 0,
		CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
		CURLOPT_RESOLVE => $resolve,
		CURLOPT_SSL_VERIFYHOST => 2,
		CURLOPT_SSL_VERIFYPEER => true,
		CURLOPT_TIMEOUT => $timeout,
		CURLOPT_USERAGENT => 'Javuni RSS Reader',
		CURLOPT_WRITEFUNCTION => function($curl, $chunk) use (&$body, &$tooLarge, $maxBytes)
		{
			if (strlen($body) + strlen($chunk) > $maxBytes)
			{
				$tooLarge = true;
				return 0;
			}

			$body .= $chunk;
			return strlen($chunk);
		},
	));

	$result = curl_exec($curl);
	$status = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
	$error = curl_error($curl);
	curl_close($curl);

	if ($result === false)
	{
		throw new RuntimeException($tooLarge ? 'The response exceeded the size limit.' : 'The remote server could not be reached: '.$error);
	}

	if ($status < 200 || $status >= 300)
	{
		throw new RuntimeException('The remote server returned HTTP '.$status.'.');
	}

	return $body;
}

function javuni_parse_xml($contents)
{
	$previousErrorMode = libxml_use_internal_errors(true);
	$xml = simplexml_load_string($contents, 'SimpleXMLElement', LIBXML_NONET | LIBXML_NOCDATA);
	libxml_clear_errors();
	libxml_use_internal_errors($previousErrorMode);

	if ($xml === false)
	{
		throw new RuntimeException('The remote response is not valid XML.');
	}

	return $xml;
}

function javuni_safe_html($html)
{
	$html = (string) $html;
	if ($html === '')
	{
		return '';
	}

	$document = new DOMDocument('1.0', 'UTF-8');
	$previousErrorMode = libxml_use_internal_errors(true);
	$document->loadHTML(
		'<?xml encoding="UTF-8"><div id="javuni-safe-root">'.$html.'</div>',
		LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET
	);
	libxml_clear_errors();
	libxml_use_internal_errors($previousErrorMode);

	$root = $document->getElementById('javuni-safe-root');
	if (!$root)
	{
		return '';
	}

	$allowedTags = array(
		'a', 'b', 'blockquote', 'br', 'div', 'em', 'h1', 'h2', 'h3', 'h4',
		'h5', 'h6', 'hr', 'i', 'img', 'li', 'mark', 'ol', 'p', 'span', 'strong',
		'table', 'tbody', 'td', 'th', 'thead', 'tr', 'u', 'ul',
	);
	$removedTags = array('iframe', 'object', 'script', 'style', 'svg', 'form');

	$sanitize = function($parent) use (&$sanitize, $allowedTags, $removedTags)
	{
		$children = array();
		foreach ($parent->childNodes as $child)
		{
			$children[] = $child;
		}

		foreach ($children as $child)
		{
			if ($child->nodeType === XML_COMMENT_NODE)
			{
				$parent->removeChild($child);
				continue;
			}

			if ($child->nodeType !== XML_ELEMENT_NODE)
			{
				continue;
			}

			$tag = strtolower($child->nodeName);
			if (in_array($tag, $removedTags, true))
			{
				$parent->removeChild($child);
				continue;
			}

			if (!in_array($tag, $allowedTags, true))
			{
				while ($child->firstChild)
				{
					$parent->insertBefore($child->firstChild, $child);
				}
				$parent->removeChild($child);
				continue;
			}

			$attributes = array();
			foreach ($child->attributes as $attribute)
			{
				$attributes[] = $attribute->name;
			}

			foreach ($attributes as $attribute)
			{
				$value = $child->getAttribute($attribute);
				if ($attribute === 'href' && $tag === 'a')
				{
					$safeUrl = javuni_safe_url($value, true);
					if ($safeUrl !== '')
					{
						$child->setAttribute('href', $safeUrl);
						continue;
					}
				}
				elseif ($attribute === 'src' && $tag === 'img')
				{
					$safeUrl = javuni_safe_url($value);
					if ($safeUrl !== '')
					{
						$child->setAttribute('src', $safeUrl);
						continue;
					}
				}
				elseif (in_array($attribute, array('alt', 'title'), true))
				{
					continue;
				}
				elseif (in_array($attribute, array('width', 'height'), true) && ctype_digit($value))
				{
					continue;
				}

				$child->removeAttribute($attribute);
			}

			$sanitize($child);
		}
	};

	$sanitize($root);
	$result = '';
	foreach ($root->childNodes as $child)
	{
		$result .= $document->saveHTML($child);
	}

	return $result;
}
