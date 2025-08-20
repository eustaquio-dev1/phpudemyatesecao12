<?php

session_id('2uu1j9rnb5n84hu2uuggv4t1im');

require_once("config.php");

session_regenerate_id();

echo session_id();

var_dump($_SESSION);

?>
