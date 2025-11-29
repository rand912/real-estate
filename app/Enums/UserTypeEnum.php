<?php

namespace App\Enums;

enum UserTypeEnum: int {
    case MANAGER = 0;
    case OWNER   = 1;
    case CUSTOMER = 2;
}
