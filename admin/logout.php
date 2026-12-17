<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
admin_logout();
redirect('/admin/login');
