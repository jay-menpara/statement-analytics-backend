<?php

namespace App\Enums;

enum StatementStatus: string
{
    case Uploaded = 'uploaded';
    case Parsing  = 'parsing';
    case Parsed   = 'parsed';
    case Failed   = 'failed';

    public function label(): string
    {
        return match($this) {
            self::Uploaded => 'Uploaded',
            self::Parsing  => 'Parsing',
            self::Parsed   => 'Parsed',
            self::Failed   => 'Failed',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this, [self::Parsed, self::Failed]);
    }
}
