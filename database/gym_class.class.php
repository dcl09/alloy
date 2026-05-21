<?php
class GymClass
{
    public int $id;
    public string $name;
    public string $description;
    public string $image_url;

    public function __construct(int $id, string $name, string $description, string $image_url)
    {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->image_url = $image_url;
    }
}
