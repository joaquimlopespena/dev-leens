<?php

declare(strict_types=1);

namespace App\Enums;

enum UserRole: string
{
    case Cto = 'cto';
    case Recruiter = 'recruiter';

    public function label(): string
    {
        return match ($this) {
            self::Cto => 'CTO / Administrador',
            self::Recruiter => 'Recrutador',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
