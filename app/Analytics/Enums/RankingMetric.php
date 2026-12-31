<?php

namespace App\Analytics\Enums;

enum RankingMetric: string
{
    /**
     * Número de convenios realizados.
     */
    case Convenios = 'convenios';

    /**
     * Número total de gestiones.
     */
    case Gestiones = 'gestiones';

    /**
     * Número de contactos efectivos.
     */
    case Contactos = 'contactos';

    /**
     * Productividad (Convenios / Contactos).
     */
    case Productividad = 'productividad';

    /**
     * Monto recuperado.
     */
    case Recuperacion = 'recuperacion';

    /**
     * Intensidad de gestión.
     */
    case Intensidad = 'intensidad';
}