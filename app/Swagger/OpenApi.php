<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    description: "Справочник Организаций/Зданий/Деятельностей",
    title: "Secunda Orgs API"
)]
#[OA\Server(
    url: "http://localhost:8000",
    description: "Local"
)]
#[OA\SecurityScheme(
    securityScheme: "api_key",
    type: "apiKey",
    name: "X-API-Key",
    in: "header"
)]
final class OpenApi {}
