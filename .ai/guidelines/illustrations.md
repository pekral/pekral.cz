# Website illustration style

Use this direction for every new generated illustration on pekral.cz, including page headers, blog covers, thumbnails and social previews. Keep real portraits, product screenshots, brand marks and technical diagrams accurate.

## Start with the subject

1. Read the page or article. Pick one concrete object or action that explains its main idea. Give each article its own motif.
2. Open at least one visual reference from this repository before generating. Use the [computer](../../public/assets/hello-computer.webp) for the palette and texture, the [toolbox](../../public/assets/toolbox.webp) for a compact silhouette and the [paper plane](../../public/assets/paper-plane.webp) for movement. For wide compositions, see the [Skill Checker cover](../../content/blog/skill-checker-static-analysis-agent-skills/photo.jpg).
3. Reuse the visual language. Change the subject and composition. Keep the image legible at thumbnail size.

## Prompt template

Replace the brackets and append one of the composition instructions below.

> Draw [subject and action] as a playful editorial illustration inspired by Czech children's book design and screen printing of the 1960s. Use bold flat cut-paper shapes with slightly irregular edges, sparse dry ink speckles and coarse black halftone dots in the shadows. Limit the inks to warm ivory (#FFEAC3), vivid tangerine (#FF680F), petrol teal (#116F70) and charcoal (#1E1C1A). Use one clear silhouette, a little asymmetry and generous negative space. Keep the mood warm, witty and understated. No text, letters, numerals, logos, watermarks, photorealism, 3D rendering, gradients, neon effects or decorative clutter.

### Page illustrations

> Isolate the complete object on a genuinely transparent background. Use light edges where the silhouette meets the dark site. Leave space on all sides. No frame or cast shadow outside the object.

Save a transparent WebP in `public/assets/`. For a typical square page header use 512 × 512 px. Use 800 × 800 px for the larger homepage illustration. Match the HTML width and height to the file. Use empty alt text for decorative art. Give informative images a short localized alternative.

### Blog covers

> Compose a horizontal 16:9 print on a solid warm ivory or petrol teal paper background. Extend the paper to all four edges. Keep the main action in the middle two thirds, with clear breathing room above and below. Use a single strong focal point that still reads at 160 × 90 px.

Export an opaque sRGB JPEG at 1280 × 720 px to `content/blog/<slug>/photo.jpg`. The article, list, homepage and social preview share this file through `/blog/<slug>/image?v=<content-hash>`. The site computes the version from the JPEG automatically. Keep the headline in HTML.

## Check the result

Compare the rendered image with the references on mobile and desktop. Check the silhouette, crop, contrast and file size. For blog art, verify the small preview and full article, and confirm the image URL serves the correct JPEG. Keep generation source files outside the public directory.
