<?php

declare(strict_types = 1);

namespace Fusio\Model\Consumer;

use PSX\Schema\Attribute\Description;

#[Description('Dynamic form configuration entity')]
class Form implements \JsonSerializable, \PSX\Record\RecordableInterface
{
    #[Description('Uniquely identifies the object schema type')]
    protected ?string $kind = null;
    #[Description('Unique identifier for the form')]
    protected ?int $id = null;
    #[Description('Name of the form')]
    protected ?string $name = null;
    #[Description('Target action path or route triggered on form submission')]
    protected ?string $action = null;
    #[Description('HTTP method used to submit the form (e.g., POST)')]
    protected ?string $method = null;
    #[Description('JSON Schema validating form structure and data inputs')]
    protected mixed $jsonSchema = null;
    #[Description('A JSON Forms UI schema (https://jsonforms.io/docs/uischema) which describes the layout and the controls of this form i.e. {"type": "VerticalLayout", "elements": [{"type": "Control", "scope": "#/properties/title"}]}. The scope of a control references a property of the provided jsonSchema. The form app of Fusio renders this format, a custom frontend app can also use a different format')]
    protected mixed $uiSchema = null;
    #[Description('Custom metadata key-value mapping')]
    protected ?\Fusio\Model\Common\Metadata $metadata = null;
    public function setKind(?string $kind): void
    {
        $this->kind = $kind;
    }
    public function getKind(): ?string
    {
        return $this->kind;
    }
    public function setId(?int $id): void
    {
        $this->id = $id;
    }
    public function getId(): ?int
    {
        return $this->id;
    }
    public function setName(?string $name): void
    {
        $this->name = $name;
    }
    public function getName(): ?string
    {
        return $this->name;
    }
    public function setAction(?string $action): void
    {
        $this->action = $action;
    }
    public function getAction(): ?string
    {
        return $this->action;
    }
    public function setMethod(?string $method): void
    {
        $this->method = $method;
    }
    public function getMethod(): ?string
    {
        return $this->method;
    }
    public function setJsonSchema(mixed $jsonSchema): void
    {
        $this->jsonSchema = $jsonSchema;
    }
    public function getJsonSchema(): mixed
    {
        return $this->jsonSchema;
    }
    public function setUiSchema(mixed $uiSchema): void
    {
        $this->uiSchema = $uiSchema;
    }
    public function getUiSchema(): mixed
    {
        return $this->uiSchema;
    }
    public function setMetadata(?\Fusio\Model\Common\Metadata $metadata): void
    {
        $this->metadata = $metadata;
    }
    public function getMetadata(): ?\Fusio\Model\Common\Metadata
    {
        return $this->metadata;
    }
    /**
     * @return \PSX\Record\RecordInterface<mixed>
     */
    public function toRecord(): \PSX\Record\RecordInterface
    {
        /** @var \PSX\Record\Record<mixed> $record */
        $record = new \PSX\Record\Record();
        $record->put('kind', $this->kind);
        $record->put('id', $this->id);
        $record->put('name', $this->name);
        $record->put('action', $this->action);
        $record->put('method', $this->method);
        $record->put('jsonSchema', $this->jsonSchema);
        $record->put('uiSchema', $this->uiSchema);
        $record->put('metadata', $this->metadata);
        return $record;
    }
    public function jsonSerialize(): object
    {
        return (object) $this->toRecord()->getAll();
    }
}

