<?php

namespace Reviews;

interface ReviewsManagerInterface {
    public function getAllReviews(): array;
    public function deleteReview(int $id): bool;
}
