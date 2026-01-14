<?php
// private/index.php
// Prevent accidental directory exposure or browsing
http_response_code(403);
exit('Forbidden');
