<?php

namespace App;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Customer & Invoice Management API',
    description: 'REST API for managing customers and invoices with Laravel Sanctum authentication.'
)]
#[OA\Server(url: 'http://localhost:8000', description: 'Local Development Server')]
#[OA\SecurityScheme(
    securityScheme: 'sanctum',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'JWT',
    description: 'Enter your Sanctum API token'
)]
class SwaggerInfo {}
