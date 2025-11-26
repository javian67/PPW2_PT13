<?php

namespace App\Http\Controllers;

use OpenApi\Annotations as OA; // <--- Import ini
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

/**
 * @OA\Info(
 * title="Job Portal API",
 * version="1.0.0",
 * description="Swagger documentation for the Job Portal service"
 * )
 */
abstract class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}