---
extends: _layouts.post
section: content
title: From Simple Analytics to TigaInsights
date: 2026-12-16
description: I wanted more than monthly website stats, so I built a simple analytics dashboard for Tigasoft projects and clients.
cover_image: https://res.cloudinary.com/langitlupakintoncloud/image/upload/v1797456945/whzan2blg9jm0r0wzz31.png
featured: false
categories: [ dev, project ]
---

I first set up Simple Analytics for my blog and some Tigasoft projects. I also used it for client sites like Alora.

It did what I needed, but I mostly got monthly stats. Then I received an email saying the free plan would require a Simple Analytics badge on the site.

![Email about the Simple Analytics free-plan badge](https://res.cloudinary.com/langitlupakintoncloud/image/upload/v1797444698/zmtailo6odieeof7ueid.png)

I understand why they made the change. It just wasn't a great fit for me. I wanted basic analytics, and now I'd have to put a badge on the site to keep using the free plan.

I'm a bit of a developer myself, so I thought: why not make my own?

I wanted to see simple things like which pages people visit, where they're from, and when they visit. I also wanted the data to stay available in a dashboard, especially for client projects. Saving a report locally or only checking monthly stats wasn't ideal if someone wanted to look back later.

That became TigaInsights. It's for Tigasoft projects and client sites like Alora.

It wasn't as simple as I first expected. Getting country information means using a geolocation API and a queue, but it's still been manageable.

Now, while I'm going through old blog posts, I can see which pages are getting visits, where people are coming from, and when they're reading them.

![A live sample of the TigaInsights analytics dashboard](https://res.cloudinary.com/langitlupakintoncloud/image/upload/v1797444698/kgqrez2gcbsrtfw66j88.png)

It's fun. A bit like the first time I got Google Analytics working, but simpler.
