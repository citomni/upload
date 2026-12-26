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
 * Megapixels: Util that writes a pixel count as a number of megapixels for end-user text.
 *
 * Gives the pixel limit in rejection messages one notation, so a limit reads the same in every
 * app. The word for the unit belongs to the translated text, and which decimal separator the text
 * uses is left to the caller.
 *
 * Rules:
 * - Never overstate a count: Round down, so a limit that a text names is never above the real
 *   limit.
 * - Use decimal units: 1 megapixel is 1000000 pixels.
 */
class Megapixels {

	/** Pixels in a tenth of a megapixel, the smallest count that is not written as 0. */
	public const int TENTH = 100_000;


	/**
	 * Write a pixel count in megapixels, without a unit.
	 *
	 * Behavior:
	 * - At most one decimal, rounded down, and without the decimal when it is 0. With "," as
	 *   separator, 25000000 is "25", 35561344 is "35,5" and 999999 is "0,9".
	 * - A count below TENTH is "0".
	 * - No thousands separator.
	 *
	 * Typical usage:
	 *   $limit = Megapixels::format(25_000_000, ','); // '25'
	 *
	 * @param  int  $pixels  Pixel count, >= 0.
	 * @param  string  $decimalSeparator  Text between the whole number and the decimal, such as "," or "."; not empty.
	 * @return string
	 * @throws \InvalidArgumentException  When the count is negative or the separator is empty.
	 */
	public static function format(int $pixels, string $decimalSeparator): string {
		if ($pixels < 0) {
			throw new \InvalidArgumentException('A pixel count cannot be negative.');
		}

		if ($decimalSeparator === '') {
			throw new \InvalidArgumentException('The decimal separator cannot be empty.');
		}

		$tenths = \intdiv($pixels, self::TENTH);
		$decimal = $tenths % 10;

		return \intdiv($tenths, 10) . ($decimal === 0 ? '' : $decimalSeparator . $decimal);
	}


}
