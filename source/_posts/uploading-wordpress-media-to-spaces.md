---
extends: _layouts.post
section: content
title: Uploading WordPress Media to DigitalOcean Spaces
date: 2025-03-19
description: How I handled media uploads to DigitalOcean Spaces for a headless WordPress project.
cover_image: https://res.cloudinary.com/langitlupakintoncloud/image/upload/v1742379859/hugo/jcos.io/jj4w4nfq5fbjqdmd4o93.png
featured: true
categories: [ dev ]
---

I sometimes use WordPress when I need a quick CMS with a ready-to-use API.

I used this setup for an LMS I built using Laravel and Livewire. WordPress was just there to manage the content, and I used [Bedrock](https://roots.io/bedrock/) for the installation.

One thing I wanted was to keep the uploaded media files separate from the WordPress server. It makes backups and server migrations easier.

I used to use [WP Offload Media](https://deliciousbrains.com/wp-offload-media/pricing/) for this, but the pricing is too high for my taste.

So I did it myself.

### Before You Use This

This was intended for a headless WordPress setup. I didn't need WordPress to generate thumbnails or different image sizes.

You could also put this code in your own WordPress plugin. I just added it to functions.php since that's all I needed for this project.

### Setup

Install the AWS SDK in your Bedrock project:

```bash
composer require aws/aws-sdk-php
```

Configure these environment variables in Bedrock:

```dotenv
SPACES_BUCKET=
SPACES_KEY=
SPACES_SECRET=
SPACES_REGION=
SPACES_ENDPOINT=
SPACES_PUBLIC_URL=
```

The endpoint is the regional Spaces endpoint, while the public URL is the URL of your bucket. This example assumes the uploaded media is intended to be public.

### functions.php

Here's an adapted version of the upload hook. It keeps the local file available for WordPress processing and changes the attachment URL to point to Spaces.

```php
add_filter('wp_handle_upload', function ($upload) {
    try {
        $bucket = \Roots\env('SPACES_BUCKET');
        $client = new \Aws\S3\S3Client([
            'version' => 'latest',
            'region' => \Roots\env('SPACES_REGION'),
            'endpoint' => \Roots\env('SPACES_ENDPOINT'),
            'credentials' => [
                'key' => \Roots\env('SPACES_KEY'),
                'secret' => \Roots\env('SPACES_SECRET'),
            ],
        ]);

        $directory = wp_get_upload_dir();
        $relativePath = ltrim(
            substr($upload['file'], strlen($directory['basedir'])),
            '/'
        );
        $key = 'media/' . $relativePath;

        $client->putObject([
            'Bucket' => $bucket,
            'Key' => $key,
            'SourceFile' => $upload['file'],
            'ContentType' => $upload['type'],
            'ACL' => 'public-read',
        ]);
    } catch (\Exception $e) {
        error_log('Spaces upload failed: ' . $e->getMessage());
    }

    return $upload;
});

add_filter('wp_get_attachment_url', function ($url, $attachmentId) {
    $path = get_post_meta($attachmentId, '_wp_attached_file', true);
    if (!$path || !\Roots\env('SPACES_PUBLIC_URL')) {
        return $url;
    }

    // Only use the remote URL for attachments explicitly marked as offloaded.
    $remote = get_post_meta($attachmentId, '_spaces_url', true);

    return $remote ?: $url;
}, 10, 2);
```

The upload hook above is only the upload portion of the integration. To serve the remote URL reliably, the attachment creation step must save the successful upload's public URL in the `_spaces_url` attachment metadata. Do not set that metadata when an upload fails.

This example does not implement that attachment bookkeeping, thumbnail synchronization, remote deletion, or local file cleanup. It is not a complete drop-in replacement for a media offloading plugin.

**December 2026 update:** I've revised the example to avoid deleting the local file while WordPress is still processing it. This revised snippet has not been retested against the original LMS. The original project used a headless setup where I only needed the original media files.

If you need full media library support or automatic local cleanup, you'll need to handle those separately.

Or, if you still feel like spending, you can [support me](/support/) and buy my ["Buyer's Remorse"](/support/) package.

P.S. Yeah, I know the featured image is a bit pixelated, but oh well.

Bye!
