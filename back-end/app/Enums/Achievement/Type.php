<?php


namespace App\Enums\Achievement;

use App\Enums\BaseEnum;

enum Type: string
{
    use BaseEnum;
    case TOTAL_SPENT = 'total spent';
    case TOTAL_SPENT_IN_SINGLE_PURCHASE = 'total spent in single purchase';
    case PURCHASE_COUNT = 'purchase count';
    case ITEMS_PURCHASED = 'items purchased';
}
