<?php

namespace App\Http\Requests;

/**
 * De momento idéntica a StoreActivityRequest: hereda authorize(), rules(),
 * messages() y attributes(). Existe aparte porque crear y editar dejarán de
 * ser iguales (sesión 9: solo quien organiza podrá editar).
 */
class UpdateActivityRequest extends StoreActivityRequest
{
    //
}
