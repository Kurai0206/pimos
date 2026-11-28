<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "API REST Pimos",
    description: "Documentación interactiva de autenticación y gestión del menú (CRUD) con control de acceso basado en roles."
)]
#[OA\Server(
    url: "http://127.0.0.1:8000",
    description: "Servidor local de desarrollo"
)]
#[OA\SecurityScheme(
    securityScheme: "bearerAuth",
    type: "http",
    scheme: "bearer",
    bearerFormat: "JWT/Sanctum",
    description: "Ingresa el token obtenido en el endpoint de login (sin escribir 'Bearer ' si Swagger lo antepone, o según el formato configurado)."
)]
abstract class Controller
{
    //
}