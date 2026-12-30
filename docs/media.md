# Media

*Content → Media library*: JPEG, PNG, WebP, GIF and PDF (no SVG), up to 10 MB by default (`cosmos.media`; PHP has a separate `upload_max_filesize` limit, usually 2M). Files go to the `public` disk (`cosmos:install` runs `storage:link`). In a layout: the `Cosmos\Media\UI\Block\Image` block with `media_id` (React: `Cosmos_Media::Image`); in a form: `MediaField::make('image_id', __('Image'))`; in code: `MediaStorage::url($media, 640)`.

Resized copies (`cosmos.media.widths`) are made on upload. For a file uploaded earlier, the address of a missing copy points to `/media-variant/{media}/{width}`, which makes it and redirects to it, so rendering a page never resizes images.
