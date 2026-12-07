# Pabili Po: homepage

Static homepage for pabilipo.ph. It's plain HTML, CSS and JavaScript with no build step.

```
index.html   page markup
styles.css   all styles (brand palette in :root)
main.js      scroll animations, header menu, particles
assets/      logo and hero scene images
```

## Deploying

The `main` branch is the live site. Hostinger pulls it into `public_html` whenever `main` changes. Hostinger's Git deploy is connected to this repo, and GitHub calls its webhook on every push.

To publish a change:

1. Edit the files and preview them locally.
2. Commit, then push to `main`.
3. Hostinger deploys it within a few seconds. Press Ctrl + F5 on the live site to see it.

To try something without touching the live site, work on a separate branch and merge it into `main` when it's ready.

## Before launch

Some links still point to `#`: the Mission & Vision button, the social links, the footer company and legal links, and the shop and register buttons. The testimonials are placeholders.
