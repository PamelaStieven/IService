<?php

namespace App\Enums;

enum CategoriaServico: string
{
    case Manutencao = 'Manutenção';
    case Instalacao = 'Instalação';
    case Reparo = 'Reparo';
    case Eletronica = 'Eletrônica';

    public static function values(): array
    {
        return array_map(
            static fn (self $categoria): string => $categoria->value,
            self::cases()
        );
    }
}
