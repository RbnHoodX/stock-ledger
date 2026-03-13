<?php

declare(strict_types=1);

/**
 * Domain constants used across the stock-ledger system.
 *
 * Centralises magic strings and values so that modules
 * reference a single source of truth.
 */
class Constants
{
    // Bin kinds
    public const KIND_SUPPLY = 'supply';
    public const KIND_DEMAND = 'demand';
    public const KIND_TRANSIT = 'transit';
    public const KIND_WASTE = 'waste';
    public const KIND_QUARANTINE = 'quarantine';

    // Movement memo prefixes
    public const MEMO_TRANSFER = 'transfer';
    public const MEMO_ADJUSTMENT = 'adjustment';
    public const MEMO_WRITE_OFF = 'write-off';
    public const MEMO_RETURN = 'return';
    public const MEMO_RECOUNT = 'recount';

    // Format tokens
    public const DATE_FORMAT = 'Y-m-d H:i:s';
    public const CSV_HEADER = 'id,source,dest,qty,memo';

    // Limits
    public const MAX_BIN_NAME = 64;
    public const MAX_MEMO = 255;
    public const MIN_QTY = 1;

    /** @return string[] */
    public static function allKinds(): array
    {
        return [
            self::KIND_SUPPLY,
            self::KIND_DEMAND,
            self::KIND_TRANSIT,
            self::KIND_WASTE,
            self::KIND_QUARANTINE,
        ];
    }

    /** @return string[] */
    public static function allMemoPrefixes(): array
    {
        return [
            self::MEMO_TRANSFER,
            self::MEMO_ADJUSTMENT,
            self::MEMO_WRITE_OFF,
            self::MEMO_RETURN,
            self::MEMO_RECOUNT,
        ];
    }

    public static function isValidKind(string $kind): bool
    {
        return in_array($kind, self::allKinds(), true);
    }
}
