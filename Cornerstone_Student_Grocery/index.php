<?php
require __DIR__ . '/php/inc/layout.php';
require_once __DIR__ . '/php/inc/home_view.php';

page_start('Home', 'home');
home_view(current_user());
home_footer();
page_end([], false);
