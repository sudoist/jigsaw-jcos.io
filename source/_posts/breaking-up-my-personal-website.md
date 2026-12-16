---
extends: _layouts.post
section: content
title: Breaking Up My Personal Website
date: 2026-12-16
description: How my personal website went from one Hugo site to separate applications, and why I ended up using Jigsaw for my blog.
cover_image: https://res.cloudinary.com/langitlupakintoncloud/image/upload/v1797432433/kqdo2acdhb81xk2dcf99.png
featured: false
categories: [ anything-goes, project ]
---

Back in 2019, when I [switched from WordPress to Hugo](/posts/switching-from-wordpress-to-hugo/), one of the things that got me interested in Hugo was:

> New language to learn and use, that's a plus.

Fast forward a few years.

I forgot how to use Hugo. Haha.

I was looking at my own code and couldn't understand what I was doing back then.

![You know, I'm something of a developer myself](https://res.cloudinary.com/langitlupakintoncloud/image/upload/v1796756889/hugo/jcos.io/u13bfyouxolxrtupds2w.png)

## Breaking things apart

Around 2022–2023, I was really into trying whatever was popular in web development. Nuxt, Vue, Next.js, React and all that stuff.

I was also looking for work and wanted to update my résumé and portfolio.

Instead of figuring out how to do everything in Hugo again, I started building them separately.

Micro-frontends were also a popular topic around that time, so the idea fit quite well.

Looking at my GitHub commits, this is how my personal website evolved:

- 2019 — Hugo (jcos.io)
- 2023 — Next.js (resume.jcos.io)
- 2024 — Next.js (projects.jcos.io)
- 2025 — Jigsaw (blog.jcos.io)

Each has its own repository and can be deployed independently.

If I wanted to change something on my portfolio, I didn't have to touch my blog.

## Going back to PHP

Eventually, I just went back to Laravel. Haha.

One thing I appreciate about Laravel is how familiar it still feels across different versions.

There are changes here and there, but I can still look at an old Laravel 6 or even Laravel 4 project and understand what's going on.

With the JavaScript frameworks I was experimenting with, I found myself having to catch up more often.

Vue 2 to Vue 3, the Composition API, React components and hooks, changes to Next.js routing and directory structures.

I remember liking how easy it was to create a new page in Next.js. Just add a file to the pages directory. Then newer projects started using a different structure.

It's interesting when you're actively learning these things, but it can become a headache when you're maintaining multiple applications.

Imagine coming back to a project you haven't touched in two years just to change something on a page.

That's when I started taking a more practical approach to choosing what to use.

## Switching from Hugo to Jigsaw

The blog was the last part I moved out of Hugo.

Aside from not understanding my own code anymore, testing and deployment were becoming a hassle. I needed a newer version of Hugo to run things locally, but I wasn't updating my existing setup.

I checked out Next.js, VitePress and Docusaurus, but none of them felt quite right.

At this point, even plain HTML would have been fine. I just wanted my blog to work without having to learn something new.

Then I came across [Jigsaw](https://jigsaw.tighten.com/).

Oh, it's just Blade.

Aside from a little hiccup setting up Laradock, I got it running almost immediately.

I wasn't even concerned about replicating the features I had in Hugo. I just wanted something that could read my Markdown files while letting me work with PHP and Blade.

The main website is still using Hugo, and my résumé and portfolio are still using Next.js.

They work. No reason to rewrite them.

Nothing against Hugo or the other frameworks. I enjoyed learning and using them back then.

But this time, I wanted to work on my blog posts, not my blog.

That's all for now.
