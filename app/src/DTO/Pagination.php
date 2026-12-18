<?php

namespace App\DTO;

class Pagination
{
    public function __construct(
        public int $limit = 10,
        public int $page = 1
    ) {
    }
}