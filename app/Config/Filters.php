<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\SecureHeaders;

class Filters extends BaseConfig
{
    public $aliases = [
        'csrf'          => CSRF::class,
       
        'honeypot'      => Honeypot::class,
        'invalidchars'  => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'auth'          => \App\Filters\AuthFilter::class,
        'authguru'      => \App\Filters\GuruFilter::class,
    ];

    public $globals = [
        'before' => [
            // 'honeypot',
            'csrf',
            'invalidchars',
        ],
        'after' => [
            
            
        ],
    ];

    public $methods = [];

    public $filters = [];
   
}