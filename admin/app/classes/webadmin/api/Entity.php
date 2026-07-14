<?php

declare(strict_types=1);

namespace webadmin\api;

class Entity
{
    protected ?string $name;
    protected ?string $description;
    /** @var array<string,Field> */
    protected array $fields;
    public function __construct(?string $name = null, ?string $description = null)
    {
        $this->name = $name;
        $this->description = $description;
        $this->fields = [];
    }
    public function getName(): ?string
    {
        return $this->name;
    }
    public function getDescription(): ?string
    {
        return $this->description;
    }
    public function addField(Field $field): static
    {
        if (isset($this->fields[$field->getName()])) {
            throw new \Exception('Field already exists');
        }
        $this->fields[$field->getName()] = $field;

        return $this;
    }
    /** @return array<string,Field>  */
    public function getFields(): array
    {
        return $this->fields;
    }
    public function getSchema(): array
    {
        $schema = [
            'type'          => 'object',
            'properties'    => [],
            'required'      => []
        ];
        foreach ($this->getFields() as $field) {
            $schema['properties'][$field->getName()] = $field->getSchema();

            if ($field->getRequired()) {
                $schema['required'][] = $field->getName();
            }
        }

        return $schema;
    }
    public function getField(string $name): ?Field
    {
        return $this->fields[$name] ?? null;
    }
    public function removeField(string $name): static
    {
        unset($this->fields[$name]);

        return $this;
    }
    public function __clone()
    {
        $this->name = null;
    }
}
