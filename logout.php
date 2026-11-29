<?php
declare(strict_types=1);
require __DIR__ . '/inc/web.php';
require_post();
if (!csrf_ok()) go(logged_in() ? 'account' : 'login');
end_session();                                        // Log-out destroys the session (protection 6)
go('login');
