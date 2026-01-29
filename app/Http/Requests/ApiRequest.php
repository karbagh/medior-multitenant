<?php

namespace App\Http\Requests;

use App\Dto\Dto;
use Illuminate\Foundation\Http\FormRequest;

abstract class ApiRequest extends FormRequest
{
    abstract public function toDto(): Dto;
}
