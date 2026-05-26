<?php
class GymClass {
    public int $id;
    public string $name;
    public string $description;
    public string $image_url;
    public string $category;
    public ?float $avg_rating;
    public ?int $review_count;

    public function __construct(
        int $id, 
        string $name, 
        string $description, 
        string $image_url, 
        string $category, 
        ?float $avg_rating = null, 
        ?int $review_count = null
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->image_url = $image_url;
        $this->category = $category;
        $this->avg_rating = $avg_rating;
        $this->review_count = $review_count;
    }
}

