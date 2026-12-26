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

// English texts of citomni/upload, read by Txt with the layer "citomni/upload" and
// the file "upload". The texts must equal the English texts in the code, which
// are their source: UploadRejection::fallbackMessage() for the rejections, and
// Upload's constants TOO_LARGE_WITH_LIMIT, TOO_MANY_PIXELS and MESSAGE_WITH_NAME
// for the others.
return [

	// Rejections; the keys are UploadRejection values.
	'no_file'          => 'No file was uploaded.',
	'partial'          => 'The file was only partially uploaded. Please try again.',
	'too_large'        => 'The file is too large.',
	'empty'            => 'The file is empty.',
	'type_not_allowed' => 'This file type is not allowed.',
	'invalid_image'    => 'The image could not be processed. It may be damaged, too large, animated, or in an unsupported format.',

	// A file that is too large, with the limit it exceeded.
	'too_large_with_limit' => 'The file is too large (at most %LIMIT%).',

	// An image with too many pixels, with its size and the limit in megapixels.
	'too_many_pixels' => 'The image has too many pixels (%WIDTH% x %HEIGHT%, at most %LIMIT% megapixels).',

	// A message about one file after the client's name of the file.
	'message_with_name' => '"%NAME%": %MESSAGE%',

];
