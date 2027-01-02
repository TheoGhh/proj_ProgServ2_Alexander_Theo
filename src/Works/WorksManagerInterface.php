<?php

namespace Works;

interface WorksManagerInterface {
    public function getWorks(string $type, int $page): array;
    public function countWorks(string $type): int;
}
