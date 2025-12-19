<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Cross-Origin Resource Sharing (CORS) Configuration
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
 */
class Cors extends BaseConfig
{
    /**
     * The default CORS configuration.
     *
     * @var array{
     *      allowedOrigins: list<string>,
     *      allowedOriginsPatterns: list<string>,
     *      supportsCredentials: bool,
     *      allowedHeaders: list<string>,
     *      exposedHeaders: list<string>,
     *      allowedMethods: list<string>,
     *      maxAge: int,
     *  }
     */
    public array $default = [
        // Boleh dikosongkan, karena kita pakai patterns (port Flutter berubah-ubah)
        'allowedOrigins' => [
            'http://localhost:8080',
            'http://127.0.0.1:8080',
        ],

        // Ini yang penting untuk Flutter Web (port random)
        'allowedOriginsPatterns' => [
            'http://localhost:\d+',
            'http://127\.0\.0\.1:\d+',
        ],

        'supportsCredentials' => false,

        // Header yang diizinkan
        'allowedHeaders' => [
            'Content-Type',
            'Accept',
            'Authorization',
            'X-Requested-With',
        ],

        'exposedHeaders' => [],

        // Method CRUD
        'allowedMethods' => [
            'GET',
            'POST',
            'PUT',
            'DELETE',
            'OPTIONS',
        ],

        'maxAge' => 7200,
    ];
}
