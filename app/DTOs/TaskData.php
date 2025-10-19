<?php

namespace App\DTOs;

class TaskData
{
    public function __construct(
        public string $title,
        public ?string $description,
        public string $status,
        public ?int $assigned_user_id,
        public ?string $due_date
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            $data['title'],
            $data['description'] ?? null,
            $data['status'] ?? 'pending',
            $data['assigned_user_id'] ?? null,
            $data['due_date'] ?? null
        );
    }

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
            'assigned_user_id' => $this->assigned_user_id,
            'due_date' => $this->due_date,
        ];
    }
}
