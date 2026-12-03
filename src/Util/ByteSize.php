<?php
declare(strict_types=1);
/*
 * This file is part of the CitOmni framework.
 * Low overhead, high performance, ready for anything.
 *
 * For more information, visit https://github.com/citomni
 *
 * Copyright (c) 2012-present Lars Grove Mortensen
 * SPDX-License-Identifier: MIT
 *
 * For full copyright, trademark, and license information,
 * please see the LICENSE file distributed with this source code.
 */

namespace CitOmni\Upload\Util;


/**
 * ByteSize: Util that writes a byte count as a short size for end-user text.
 *
 * Gives the limits in rejection messages one notation, so a limit reads the same in every
 * app. Which decimal separator a text uses is left to the caller.
 *
 * Rules:
 * - Never overstate a size: Round down, so a limit that a text names is never above the real
 *   limit.
 * - Use binary units: 1 KB is 1024 bytes.
 */
class ByteSize {

	/** Units above bytes; the unit at index i is 1024 to the power i + 1. */
	private const array UNITS = ['KB', 'MB', 'GB', 'TB'];


	/**
	 * Write a byte count with the largest unit that holds at least one of it.
	 *
	 * Behavior:
	 * - Below 1024 bytes: The count and " B", such as "512 B".
	 * - From 1024 bytes: KB, MB, GB or TB with at most one decimal, rounded down, and without
	 *   the decimal when it is 0. With "," as separator, 600000 is "585,9 KB", 1572864 is
	 *   "1,5 MB" and 15728640 is "15 MB".
	 * - No thousands separator. Below TB the number before the unit is below 1024.
	 *
	 * Typical usage:
	 *   $limit = ByteSize::format(15 * 1024 * 1024, ','); // '15 MB'
	 *
	 * @param  int  $bytes  Byte count, >= 0.
	 * @param  string  $decimalSeparator  Text between the whole number and the decimal, such as "," or "."; not empty.
	 * @return string
	 * @throws \InvalidArgumentException  When the count is negative or the separator is empty.
	 */
	public static function format(int $bytes, string $decimalSeparator): string {
		if ($bytes < 0) {
			throw new \InvalidArgumentException('A byte count cannot be negative.');
		}

		if ($decimalSeparator === '') {
			throw new \InvalidArgumentException('The decimal separator cannot be empty.');
		}

		if ($bytes < 1024) {
			return $bytes . ' B';
		}

		$index = 0;
		while ($index < \count(self::UNITS) - 1 && $bytes >= 1024 ** ($index + 2)) {
			$index++;
		}

		$unit = 1024 ** ($index + 1);
		$whole = \intdiv($bytes, $unit);

		// The remainder is below 1024 ** 4, so ten times it stays far below PHP_INT_MAX.
		$tenth = \intdiv(($bytes % $unit) * 10, $unit);

		return $whole . ($tenth === 0 ? '' : $decimalSeparator . $tenth) . ' ' . self::UNITS[$index];
	}


}
