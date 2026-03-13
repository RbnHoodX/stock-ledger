<?php

declare(strict_types=1);

/**
 * Application-level settings for the stock-ledger system.
 *
 * Provides default values and runtime overrides for warehouse
 * configuration such as naming rules, capacity limits, and
 * format preferences.
 */
class Settings
{
    /** @var array<string, mixed> */
    private array $values;

    /** @var array<string, mixed> */
    private static array $defaults = [
        'max_bin_name_length' => 64,
        'min_qty' => 1,
        'default_kind' => 'supply',
        'allowed_kinds' => ['supply', 'demand', 'transit', 'waste', 'quarantine'],
        'date_format' => 'Y-m-d H:i:s',
        'csv_delimiter' => ',',
        'csv_enclosure' => '"',
        'json_pretty' => true,
        'log_level' => 'info',
        'max_memo_length' => 255,
    ];

    public function __construct(array $overrides = [])
    {
        $this->values = array_merge(self::$defaults, $overrides);
    }

    public function get(string $key, mixed $fallback = null): mixed
    {
        return $this->values[$key] ?? $fallback;
    }

    public function set(string $key, mixed $value): void
    {
        $this->values[$key] = $value;
    }

    public function has(string $key): bool
    {
        return array_key_exists($key, $this->values);
    }

    public function maxBinNameLength(): int
    {
        return (int) $this->values['max_bin_name_length'];
    }

    public function defaultKind(): string
    {
        return (string) $this->values['default_kind'];
    }

    /** @return string[] */
    public function allowedKinds(): array
    {
        return (array) $this->values['allowed_kinds'];
    }

    public function dateFormat(): string
    {
        return (string) $this->values['date_format'];
    }

    public function csvDelimiter(): string
    {
        return (string) $this->values['csv_delimiter'];
    }

    public function csvEnclosure(): string
    {
        return (string) $this->values['csv_enclosure'];
    }

    public function jsonPretty(): bool
    {
        return (bool) $this->values['json_pretty'];
    }

    public function maxMemoLength(): int
    {
        return (int) $this->values['max_memo_length'];
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return $this->values;
    }

    public static function defaults(): self
    {
        return new self();
    }
}
