<?php
require __DIR__ . '/vendor/autoload.php';

use App\Classes\Auth;

Auth::logout();
Auth::redirect('login.php?logout=1');
