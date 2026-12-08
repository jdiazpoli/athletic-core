<?php
declare(strict_types=1);

namespace AthleticCore\Http;

use RuntimeException;

/** Error que la API devuelve al cliente con un código HTTP y un mensaje. */
class ErrorHttp extends RuntimeException
{
    public function __construct(public readonly int $estado, string $mensaje)
    {
        parent::__construct($mensaje);
    }
}
