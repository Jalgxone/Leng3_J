<?php

namespace App\Domain;

/**
 * Esta clase nos sirve para saber si una operación funcionó
 * o si devolvió algún error.
 */
class Result
{
    private bool $success;
    private $value;
    private ?string $error;

    private function __construct(bool $success, $value = null, ?string $error = null)
    {
        $this->success = $success;
        $this->value = $value;
        $this->error = $error;
    }

    public static function ok($value = null): self
    {
        return new self(true, $value);
    }

    public static function fail(string $error): self
    {
        return new self(false, null, $error);
    }

    public function isSuccess(): bool
    {
        return $this->success;
    }

    public function isFailure(): bool
    {
        return !$this->success;
    }

    public function getValue()
    {
        return $this->value;
    }

    public function getError(): ?string
    {
        return $this->error;
    }
}
