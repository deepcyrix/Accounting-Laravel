<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

/**
 * @OA\OpenApi(
 *
 *     @OA\Info(
 *         title="Maxima",
 *         version="1.0",
 *         description="Cash Flow Management v1",
 *
 *         @OA\Contact(
 *             name="Syvtec",
 *             email="code.syvtec@gmail.com"
 *         ),
 *
 *         @OA\License(
 *             name="MIT License",
 *             url="https://opensource.org/licenses/MIT"
 *         )
 *     ),
 *
 *     @OA\Server(
 *         description="Maxima",
 *         url="http://maxima.deepofficehub.com"
 *     ),
 *
 *     @OA\PathItem(
 *         path="/login"
 *     )
 * )
 */
class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
}
