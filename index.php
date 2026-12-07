<?php
require __DIR__ . '/app/bootstrap.php';
start_session();
redirect(current_account() ? route('exports.choix') : route('login'));
