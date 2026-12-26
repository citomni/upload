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

// Danish texts of citomni/upload, read by Txt with the layer "citomni/upload" and
// the file "upload".
return [

	// Rejections; the keys are UploadRejection values.
	'no_file'          => 'Der blev ikke uploadet nogen fil.',
	'partial'          => 'Filen blev kun delvist uploadet. Prøv igen.',
	'too_large'        => 'Filen er for stor.',
	'empty'            => 'Filen er tom.',
	'type_not_allowed' => 'Denne filtype er ikke tilladt.',
	'invalid_image'    => 'Billedet kunne ikke behandles. Det kan være beskadiget, for stort, animeret eller i et format, der ikke understøttes.',

	// A file that is too large, with the limit it exceeded.
	'too_large_with_limit' => 'Filen er for stor (maks. %LIMIT%).',

	// An image with too many pixels, with its size and the limit in megapixels.
	'too_many_pixels' => 'Billedet har for mange pixels (%WIDTH% x %HEIGHT%, højst %LIMIT% megapixels).',

	// The same for a limit that would read 0 megapixels, with the limit in pixels.
	'too_many_pixels_small_limit' => 'Billedet har for mange pixels (%WIDTH% x %HEIGHT%, højst %LIMIT% pixels).',

	// A message about one file after the client's name of the file.
	'message_with_name' => '»%NAME%«: %MESSAGE%',

];
