<?php

// La diagnostica del server non deve essere accessibile dal sito.
http_response_code(404);
header('Cache-Control: no-store');
exit;
