<?php 
namespace Config;

use Myth\Auth\Config\Auth as MythAuth;

class Auth extends MythAuth
{
    public string $landingRoute = 'admin/dashboard';
}

?>