<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

/**
 * Base exception for warehouse domain/stock rule violations handled by Core controllers.
 */
class WarehouseOperationException extends RuntimeException {}
