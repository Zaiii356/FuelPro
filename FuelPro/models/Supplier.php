<?php

declare(strict_types=1);

class Supplier extends CrudModel
{
    private string $name = '';
    private ?string $contactNumber = null;
    private ?string $address = null;

    protected function table(): string
    {
        return 'suppliers';
    }

    public function label(): string
    {
        return 'Supplier';
    }

    protected function uniqueConstraints(): array
    {
        return ['uq_suppliers_name' => ['name', 'A supplier with this name already exists.']];
    }

    protected function inUseMessage(): string
    {
        return 'This supplier has delivery records and cannot be deleted.';
    }

    // ---- getters ----------------------------------------------------------

    public function getName(): string
    {
        return $this->name;
    }

    public function getContactNumber(): ?string
    {
        return $this->contactNumber;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    // ---- setters ----------------------------------------------------------

    public function setName(mixed $value): static
    {
        $this->name = $this->cleanText('name', 'Supplier name', $value, 2, 150);

        return $this;
    }

    public function setContactNumber(mixed $value): static
    {
        $number = $this->cleanOptionalText('contact_number', 'Contact number', $value, 20);

        if ($number !== null && !isset($this->errors['contact_number']) && !preg_match('/^[0-9+() -]{7,20}$/', $number)) {
            $this->addError('contact_number', 'Contact number may only contain digits, spaces, +, -, and parentheses (7 to 20 characters).');
        }

        $this->contactNumber = $number;

        return $this;
    }

    public function setAddress(mixed $value): static
    {
        $this->address = $this->cleanOptionalText('address', 'Address', $value, 255);

        return $this;
    }

    // ---- CrudModel contract -------------------------------------------------

    public function fill(array $input): static
    {
        $this->resetErrors();

        return $this->setName($input['name'] ?? '')
            ->setContactNumber($input['contact_number'] ?? '')
            ->setAddress($input['address'] ?? '');
    }

    protected function toRow(): array
    {
        return [
            'name' => $this->name,
            'contact_number' => $this->contactNumber,
            'address' => $this->address,
        ];
    }

    public function formValues(): array
    {
        return [
            'name' => $this->name,
            'contact_number' => (string) $this->contactNumber,
            'address' => (string) $this->address,
        ];
    }

    protected function hydrate(array $row): static
    {
        $supplier = new static();
        $supplier->id = (int) $row['id'];
        $supplier->name = (string) $row['name'];
        $supplier->contactNumber = $row['contact_number'];
        $supplier->address = $row['address'];

        return $supplier;
    }

    public function search(string $keyword = '', string $filter = ''): array
    {
        $params = [];
        $where = '';

        if ($keyword !== '') {
            $where = ' WHERE (s.name ILIKE ? OR s.contact_number ILIKE ? OR s.address ILIKE ?)';
            $pattern = $this->like($keyword);
            $params = [$pattern, $pattern, $pattern];
        }

        return $this->fetchAll(
            'SELECT s.*, COUNT(d.id) AS delivery_count
             FROM suppliers s
             LEFT JOIN fuel_deliveries d ON d.supplier_id = s.id' . $where . '
             GROUP BY s.id
             ORDER BY s.name ASC',
            $params
        );
    }

    /** Dropdown list for the delivery form. */
    public function allForSelect(): array
    {
        return $this->fetchAll('SELECT id, name FROM suppliers ORDER BY name ASC');
    }
}
