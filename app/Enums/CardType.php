// app/Enums/CardType.php
<?php
namespace App\Enums;

enum CardType: string {
    case SHARE = 'share';
    case WANT = 'want';

    public function label(): string {
        return match($this) {
            self::SHARE => 'Готов поделиться',
            self::WANT => 'Хочу в свою библиотеку',
        };
    }
}