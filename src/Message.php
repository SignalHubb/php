<?php

declare(strict_types=1);

namespace SignalHub;

final class Message
{
    /**
     * @param array<string, mixed> $data
     */
    public function __construct(
        private readonly string $text,
        private readonly ?string $title = null,
        private readonly ?MessagePriority $priority = null,
        private readonly ?MessageLevel $level = null,
        private readonly array $data = [],
    ) {
        if ('' === trim($text)) {
            throw new \InvalidArgumentException('SignalHub message text cannot be empty.');
        }
    }

    public static function create(string $text): self
    {
        return new self($text);
    }

    public function withTitle(?string $title): self
    {
        return new self($this->text, $this->normalizeNullableString($title), $this->priority, $this->level, $this->data);
    }

    public function withPriority(?MessagePriority $priority): self
    {
        return new self($this->text, $this->title, $priority, $this->level, $this->data);
    }

    public function withLevel(?MessageLevel $level): self
    {
        return new self($this->text, $this->title, $this->priority, $level, $this->data);
    }

    public function with(string $key, mixed $value): self
    {
        $data = $this->data;
        $data[$key] = $value;

        return new self($this->text, $this->title, $this->priority, $this->level, $data);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function withData(array $data): self
    {
        return new self($this->text, $this->title, $this->priority, $this->level, array_replace($this->data, $data));
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        $payload = array_replace($this->data, [
            'text' => trim($this->text),
        ]);

        if (null !== $this->title) {
            $payload['title'] = $this->title;
        }

        if (null !== $this->priority) {
            $payload['priority'] = $this->priority->value;
        }

        if (null !== $this->level) {
            $payload['level'] = $this->level->value;
        }

        return $payload;
    }

    private function normalizeNullableString(?string $value): ?string
    {
        if (null === $value) {
            return null;
        }

        $value = trim($value);

        return '' === $value ? null : $value;
    }
}
