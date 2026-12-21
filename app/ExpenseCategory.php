<?php

namespace App;

enum ExpenseCategory: string
{
    case Food = 'food';
    case Transport = 'transport';
    case Bills = 'bills';
    case Shopping = 'shopping';
    case Health = 'health';
    case Fun = 'fun';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Food => '🍔 Food',
            self::Transport => '🚌 Transport',
            self::Bills => '🧾 Bills',
            self::Shopping => '🛍️ Shopping',
            self::Health => '💊 Health',
            self::Fun => '🎮 Fun',
            self::Other => '📦 Other',
        };
    }
}
