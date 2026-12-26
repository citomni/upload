# Intake suite

Isolated checks for the intake contract without HTTP: `UploadedFiles`, `storeUpload()`, `checkUpload()`, and `storeUploads()` up to and including the provenance check, `rejectionMessage()`, `rejectionMessageWithName()` and `messageWithName()`, and the shipped language files. No Composer and no database. citomni/kernel loads from `CITOMNI_TEST_VENDOR`; without it, the suite prints one `SKIP` line and ends with `0 passed, 0 failed, 1 skipped`.

```
php tests/intake/run.php
```

Expected: `40 passed, 0 failed`. With `upload_max_filesize` at 1 byte or without a limit, the case on the limit of an `INI_SIZE` rejection cannot run: `39 passed, 0 failed, 1 skipped`.

`PASS` lines go to stdout, `FAIL` lines to stderr. The last line holds the totals, and the exit code is 1 when a case fails.

## How it works

`is_uploaded_file()` is false outside an HTTP upload, so every store and check here ends at the provenance check or before it. Everything past it is covered by `tests/http-upload/`. The txt service is a `RecordingTxt` double; the image service is a double that throws when it is resolved, which proves that intake never touches it.

## Cases

`UploadedFiles`:

- `one()` keeps the five PHP keys in order without `full_path` and extra keys, returns null for `UPLOAD_ERR_NO_FILE` and for malformed or shape-confused entries, and keeps every other error code for `storeUpload()` to map.
- `many()` lists the slots of `name[]` and of a keyed field in client order without keys, skips malformed slots, and returns `[]` for anything that is not a list of file slots.
- A `$path` selects a nested field only in full, a nested list, a keyed slot, or a list slot.

`storeUpload()`:

- Client-side upload errors are rejections with `upload_error` in the context; server-side and unknown codes are `UploadStorageException` naming the code. The original name in a context is sanitized.
- An `INI_SIZE` rejection carries the smaller of the profile's `max_bytes` and `upload_max_filesize` as `max_bytes`, or `upload_max_filesize` without a profile limit; a `FORM_SIZE` rejection carries none. The suite cannot change `upload_max_filesize`, so the profile limits are chosen around the value PHP runs with.
- Developer and configuration errors (profile, `$subdir`, missing root, invalid `file_mode`) are reported before the upload error, and a malformed `$file` is a developer error.
- A raw single-file `$_FILES` entry is accepted; one the client sent as `name[]` is refused with a pointer to `UploadedFiles::one()`.
- A file that was not uploaded in the request is refused without fallback, and nothing is written.

`checkUpload()`:

- Profile errors come before the shape of `$file` and the upload error, and a malformed `$file` is a developer error naming `checkUpload()`.
- Every upload error code is mapped as in `storeUpload()`.
- Neither the storage root nor the modes are checked, because nothing is placed in storage.
- A file that was not uploaded in the request is refused without fallback, and nothing is written.

`storeUploads()`:

- An empty list stores nothing but still reports developer and configuration errors.
- Rejections are collected in order instead of stopping the batch; a server fault propagates unchanged and ends it.
- Every entry is checked before the storage root, a single entry instead of a list is a developer error, and a file that was not uploaded in the request is refused.
- The result is `#[\NoDiscard]`, and neither image nor txt is resolved.

Messages and language files:

- `rejectionMessage()` gives the English fallback in both forms without the txt service, and translates both forms through txt with the layer `citomni/upload`, the file `upload`, and the fallback as default.
- A `TooLarge` exception with an int `max_bytes` above 0 gets the text of `too_large_with_limit`, with the limit from `ByteSize::format()`; the reason form, another `max_bytes` and other reasons do not. The decimal separator is `locale.format.decimal_separator`, `.` without it, and a value that is not one character is an `UploadConfigException` naming the key, but only once a limit is written.
- An `InvalidImage` exception with an int `width`, `height` and `max_pixels` gets the text of `too_many_pixels`, with the size and the limit from `Megapixels::format()`, and with a limit that would read 0 megapixels the text of `too_many_pixels_small_limit`, with the limit in pixels, both also through txt; a missing value, a limit that is 0 or not an int, the reason form and other reasons do not.
- `rejectionMessageWithName()` puts `original_name` in front of the text in the form of `messageWithName()`, also of a translated text, and gives the text alone when the name is missing, empty or not a string.
- `messageWithName()` gives `"name": message` without txt, the form of `message_with_name` with txt, fills no placeholder that the name contains, and gives the message alone, without resolving txt, when the name is empty.
- `language/en/upload.php` and `language/da/upload.php` have one key per `UploadRejection` value in enum order, then `too_large_with_limit`, `too_many_pixels`, `too_many_pixels_small_limit` and `message_with_name`. The English texts equal the fallbacks and Upload's constants, the Danish texts are the shipped ones, and every text is non-empty and has exactly the placeholders its key fills in.
