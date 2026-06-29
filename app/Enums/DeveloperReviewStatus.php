<?php

declare(strict_types=1);

namespace App\Enums;

enum DeveloperReviewStatus: string
{
    case Watchlist = 'watchlist';
    case Interview = 'interview';
    case Shortlist = 'shortlist';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Watchlist => 'Monitorar',
            self::Interview => 'Entrevistar',
            self::Shortlist => 'Prioridade',
            self::Rejected => 'Descartar',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
