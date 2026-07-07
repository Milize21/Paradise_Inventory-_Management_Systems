<?php

namespace App\DTOs;

class ProductData
{
    public function __construct(
        public readonly int $category_id,
        public readonly int $unit_id,
        public readonly ?int $company_id,
        public readonly ?int $division_id,
        public readonly ?string $sku,
        public readonly string $name,
        public readonly int $purchase_price,
        public readonly int $quantity,
        public readonly bool $is_active,
        public readonly ?string $description,
        public readonly ?string $notes,
        public readonly ?string $image_path = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            category_id: (int) $data['category_id'],
            unit_id: (int) $data['unit_id'],
            company_id: !empty($data['company_id']) ? (int) $data['company_id'] : null,
            division_id: !empty($data['division_id']) ? (int) $data['division_id'] : null,
            sku: !empty($data['sku']) ? $data['sku'] : null,
            name: $data['name'],
            purchase_price: (int) $data['purchase_price'],
            quantity: (int) ($data['quantity'] ?? 0),
            is_active: (bool) ($data['is_active'] ?? true),
            description: empty($data['description']) ? null : $data['description'],
            notes: empty($data['notes']) ? null : $data['notes'],
            image_path: $data['image_path'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'category_id' => $this->category_id,
            'unit_id' => $this->unit_id,
            'company_id' => $this->company_id,
            'division_id' => $this->division_id,
            'sku' => $this->sku,
            'name' => $this->name,
            'purchase_price' => $this->purchase_price,
            'quantity' => $this->quantity,
            'is_active' => $this->is_active,
            'description' => $this->description,
            'notes' => $this->notes,
            'image_path' => $this->image_path,
        ];
    }
}
