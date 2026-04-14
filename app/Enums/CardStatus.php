<?php

namespace App\Enums;

enum CardStatus: string {
    case PENDING = 'pending';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
    case ARCHIVED = 'archived';

    public function label(): string {
        return match($this) {
            self::PENDING => 'На модерации',
            self::APPROVED => 'Опубликовано',
            self::REJECTED => 'Отклонено',
            self::ARCHIVED => 'В архиве',
        };
    }
    
    public function color(): string {
        return match($this) {
            self::PENDING => 'warning',
            self::APPROVED => 'success',
            self::REJECTED => 'danger',
            self::ARCHIVED => 'secondary',
        };
    }
}