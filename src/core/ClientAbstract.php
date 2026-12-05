<?php

abstract class ClientAbstract
{
  abstract protected string $apiKey { get; }
  abstract protected string $apiUrl { get; }
  abstract protected array $params { get; }

  abstract public function sendRequiest(int $locationCode, array $params = []): array|bool;
}
