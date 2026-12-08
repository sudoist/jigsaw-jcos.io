---
extends: _layouts.post
section: content
title: Deploying Jigsaw with Laravel Forge
date: 2025-03-07
description: A quick guide to deploy Jigsaw using Laravel Forge.
cover_image: https://res.cloudinary.com/langitlupakintoncloud/image/upload/v1741330277/hugo/jcos.io/hblhxvctfpm23eur7chd.jpg
featured: true
categories: [ dev ]
---

*Last updated: December 8, 2026*

This assumes that you already have a Jigsaw project ready for deployment and a new site created in Forge.

I'm currently using Forge with zero-downtime deployments.

## 1. Deployment script

Go to **Deployments** and update your deployment script.

Here's what I'm currently using:

```bash
$CREATE_RELEASE()

cd $FORGE_RELEASE_DIRECTORY

$FORGE_COMPOSER install --no-dev --no-interaction --prefer-dist --optimize-autoloader

npm install
npm run prod

# Explicitly generate production pages
./vendor/bin/jigsaw build production || exit 1

# Verify production output before activation
test -s build_production/index.html || exit 1

$ACTIVATE_RELEASE()

$RESTART_QUEUES()
```

I explicitly run the Jigsaw production build and check that `build_production/index.html` exists and isn't empty before activating the release.

## 2. Web directory

Go to **Settings** and set the **Web Directory** to `/build_production`.

This is where Jigsaw generates the production files.

## 3. Production config

Make sure to update your `config.production.php` to use your domain.

```php
<?php

return [
    'baseUrl' => 'https://blog.jcos.io',
    'production' => true,
];
```

## 4. SSL

Go to **SSL** and select the certificate you want to use. I went with Let's Encrypt.

Double-check the domains. I usually remove the www entries if I'm not using them.

![SSL domains](https://res.cloudinary.com/langitlupakintoncloud/image/upload/v1741333369/hugo/jcos.io/unqyqu60ttljefno2nem.png)

Submit and wait for the certificate to be installed.

That's pretty much it.

This site here is the end product.

Maybe I'll write about why I use Jigsaw another time.

Hope this helps, bye.
