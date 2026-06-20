<?php

namespace Src\Models;

use PDO;

class Cell extends BaseModel {
    protected $table = 'cells';

    // We can add specific cell-related database queries here if needed
    // The BaseModel handles findAll(), findById(), create(), update(), delete()
}
