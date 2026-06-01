<?php
// includes/head.php
// Common Header Assets (Meta tags, Fonts, CSS variables, Tailwind configuration)
if (!isset($pageTitle)) {
    $pageTitle = "COFFEE CREATIONS | Coffee Creations Roasters";
}
?>
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "outline-variant": "#4e453d",
                        "on-surface": "#e5e2e1",
                        "error-container": "#93000a",
                        "on-tertiary-container": "#304051",
                        "primary": "#e3c19f",
                        "on-tertiary-fixed": "#0c1d2d",
                        "copper-accent": "#B87333",
                        "inverse-on-surface": "#313030",
                        "surface-bright": "#393939",
                        "outline": "#9b8f84",
                        "surface-container-low": "#1c1b1b",
                        "tertiary-fixed": "#d4e4fa",
                        "secondary": "#e3bfb2",
                        "inverse-surface": "#e5e2e1",
                        "error": "#ffb4ab",
                        "on-tertiary": "#223243",
                        "tertiary": "#b8c8de",
                        "secondary-fixed-dim": "#e3bfb2",
                        "on-surface-variant": "#d2c4b9",
                        "surface-container-highest": "#353534",
                        "inverse-primary": "#735a3e",
                        "secondary-container": "#5d4339",
                        "surface-dim": "#131313",
                        "tertiary-container": "#9babc0",
                        "surface-container-high": "#2a2a2a",
                        "tertiary-fixed-dim": "#b8c8de",
                        "charcoal-deep": "#1A1A1A",
                        "on-error": "#690005",
                        "surface-variant": "#353534",
                        "primary-container": "#c4a484",
                        "background": "#131313",
                        "secondary-fixed": "#ffdbce",
                        "on-background": "#e5e2e1",
                        "on-primary-container": "#503a21",
                        "surface-container": "#201f1f",
                        "surface-container-lowest": "#0e0e0e",
                        "surface-tint": "#e3c19f",
                        "on-primary-fixed": "#291803",
                        "on-secondary-fixed": "#2a170f",
                        "on-secondary-container": "#d4b1a4",
                        "on-secondary": "#422b22",
                        "obsidian-black": "#0A0A0A",
                        "primary-fixed-dim": "#e3c19f",
                        "primary-fixed": "#ffddbb",
                        "paper-white": "#FAFAFA",
                        "surface": "#131313",
                        "on-tertiary-fixed-variant": "#39485a",
                        "on-primary": "#412c14",
                        "warm-gray": "#3D3A38",
                        "on-secondary-fixed-variant": "#5a4137",
                        "on-primary-fixed-variant": "#5a4229",
                        "on-error-container": "#ffdad6"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "margin-desktop": "64px",
                        "unit": "8px",
                        "gutter": "24px",
                        "margin-mobile": "16px",
                        "container-max": "1280px"
                    },
                    "fontFamily": {
                        "body-md": ["Inter"],
                        "body-lg": ["Inter"],
                        "display-lg-mobile": ["Playfair Display"],
                        "headline-md": ["Playfair Display"],
                        "label-caps": ["Inter"],
                        "button": ["Inter"],
                        "display-lg": ["Playfair Display"],
                        "headline-lg": ["Playfair Display"]
                    },
                    "fontSize": {
                        "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                        "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                        "display-lg-mobile": ["40px", {"lineHeight": "48px", "fontWeight": "700"}],
                        "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                        "label-caps": ["12px", {"lineHeight": "16px", "letterSpacing": "0.1em", "fontWeight": "600"}],
                        "button": ["14px", {"lineHeight": "20px", "letterSpacing": "0.05em", "fontWeight": "500"}],
                        "display-lg": ["64px", {"lineHeight": "72px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "headline-lg": ["32px", {"lineHeight": "40px", "fontWeight": "600"}]
                    }
                }
            }
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block;
            vertical-align: middle;
        }
        .glass-nav {
            background: rgba(10, 10, 10, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
        .hero-gradient {
            background: linear-gradient(to bottom, rgba(10,10,10,0.3) 0%, rgba(10,10,10,0.85) 100%);
        }
        .parallax-bg {
            background-attachment: fixed;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
        }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #0A0A0A; }
        ::-webkit-scrollbar-thumb { background: #3D3A38; border-radius: 10px; }
        
        /* 3D Card tilt stability transition */
        .tilt-card {
            transition: transform 0.15s cubic-bezier(0.25, 1, 0.5, 1);
            transform-style: preserve-3d;
        }
        .tilt-card > * {
            transform: translateZ(20px);
        }
        .glass {
            background: rgba(255,255,255,0.07);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.12);
        }
    </style>
</head>
