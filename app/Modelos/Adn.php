<?php


Class Adn{

    public int $id;
    public bool $hasMutation;
    public string $createdAt;
    public array $sequence;

    public function __construct(
        int $id,
        bool $hasMutation,
        string $createdAt,
        array $sequence
    ) {
        $this->id = $id;
        $this->hasMutation = $hasMutation;
        $this->createdAt = $createdAt;
        $this->sequence = $sequence;
    }
}
