=== Codex Zoom-Out Mosaic for Elementor ===
Contributors: codex
Tags: elementor, gallery, grid, scroll, gsap, animation
Requires at least: 6.4
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.8
License: GPLv2 or later

A standalone Elementor widget that enlarges the middle four tiles of one grayscale 10 × 6 grid, zooms that same grid out into color, and reveals a centered headline.

== Features ==

* Flexible reusable image list with automatic tile repetition.
* Adjustable tile count, columns, tile size, gap, radius, and opening zoom.
* Editable grayscale, contrast, brightness, overlay, headline, and scroll timing.
* Full-width layout that clips internally and avoids horizontal page overflow.
* Static mobile and reduced-motion fallback, with optional mobile animation.
* Bundled GSAP and ScrollTrigger; no CDN dependency.

== Changelog ==

= 1.0.5 =

* Adds a balanced 0.4-second scrub catch-up to soften wheel and touchpad steps while preserving the exact grid geometry and endpoints.

= 1.0.4 =

* Uses the smaller of the widget width and the document client width for deterministic scrollbar-safe grid sizing during early Elementor initialization.

= 1.0.3 =

* Recalculates the opening and final grid cells after styles and images are ready so the complete 10 × 6 plane fits the true document viewport rather than the scrollbar-inclusive browser width.

= 1.0.2 =

* Replaces the layered opening with one continuous 10 × 6 grid.
* The middle four grid cells now expand to fill the opening viewport and shrink back into place during the zoom-out.
* Applies the grayscale opening treatment in CSS before animation initialization to prevent a color flash.

= 1.0.1 =

* Adds an exact four-quadrant grayscale opening composition using the first four source images.
* Forces images to fill every tile despite WordPress or theme image-height rules.
