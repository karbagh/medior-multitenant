<?php

namespace App\Factories\Dto;

use App\Dto\Dto;
use App\Dto\Events\CreateEventRequestDto;
use Exception;

class DtoFactory
{
    /**
     * @throws Exception
     */
    public static function create(string $dtoClass, array $params = []): Dto
    {
        $dto = "App\Dto\\$dtoClass";

        if (class_exists($dto)) {
            return new $dto(...$params);
        }

        throw new Exception("Dto class not found: $dto");
    }
}
