<?php

header('Content-Type: text/plain');

echo 'PHP Version: ' . PHP_VERSION . PHP_EOL;
echo 'SAPI: ' . PHP_SAPI . PHP_EOL;
echo 'Loaded php.ini: ' . (php_ini_loaded_file() ?: 'None') . PHP_EOL;
echo 'Loaded extensions:' . PHP_EOL;

foreach (get_loaded_extensions() as $extension) {
    echo '- ' . $extension . PHP_EOL;
}
