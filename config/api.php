<?php

if (!getenv('GROQ_API_KEY')) {
	$envFile = dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';
	if (is_file($envFile) && is_readable($envFile)) {
		$environment = parse_ini_file($envFile, false, INI_SCANNER_RAW);
		if (is_array($environment) && isset($environment['GROQ_API_KEY'])) {
			putenv('GROQ_API_KEY=' . $environment['GROQ_API_KEY']);
			$_ENV['GROQ_API_KEY'] = $environment['GROQ_API_KEY'];
		}
	}
}

$apiKey = getenv('GROQ_API_KEY') ?: null;
?>
