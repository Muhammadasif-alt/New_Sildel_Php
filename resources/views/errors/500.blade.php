{{--
    500: shown when something breaks on the server. Deliberately self-contained (no layout, no
    config content, no Vite) so it still renders when the error comes from those parts.
    Bilingual because the locale may not be known at this point.
--}}
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Something went wrong | Sildel</title>
    <style>
        @font-face { font-family: 'Manrope'; font-weight: 300; font-display: swap; src: url('/fonts/manrope-latin-300-normal.woff2') format('woff2'); }
        @font-face { font-family: 'Manrope'; font-weight: 400; font-display: swap; src: url('/fonts/manrope-latin-400-normal.woff2') format('woff2'); }
        html, body { margin: 0; height: 100%; }
        body { display: flex; align-items: center; justify-content: center; padding: 24px; box-sizing: border-box; background: #000; color: #fff; font-family: 'Manrope', 'Helvetica Neue', Arial, sans-serif; text-align: center; }
        main { max-width: 560px; }
        .kicker { font-size: 0.74rem; font-weight: 400; letter-spacing: 0.32em; text-transform: uppercase; color: #c9b48c; }
        h1 { margin: 22px 0 0; font-size: clamp(2.2rem, 6vw, 3.6rem); font-weight: 300; line-height: 1.1; }
        .glow { display: block; width: min(100%, 420px); height: 3px; margin: 32px auto; border-radius: 50%; background: radial-gradient(ellipse at center, #fff 0%, rgba(255,255,255,0.8) 35%, rgba(255,255,255,0) 72%); }
        p { margin: 0 0 12px; font-size: 1rem; line-height: 1.7; }
        p.pt { color: rgba(255,255,255,0.75); }
        a { display: inline-block; margin-top: 28px; padding: 16px 30px; background: #c9b48c; color: #0b0a09; font-size: 0.74rem; letter-spacing: 0.28em; text-transform: uppercase; text-decoration: none; }
        a:hover, a:focus-visible { background: #fff; }
    </style>
</head>
<body>
    <main>
        <p class="kicker">Error 500</p>
        <h1>Something went wrong</h1>
        <span class="glow" aria-hidden="true"></span>
        <p>Our atelier is taking a short pause. Please try again in a few minutes.</p>
        <p class="pt" lang="pt-PT">Ocorreu um erro. Por favor, tente novamente dentro de alguns minutos.</p>
        <a href="/">Back to the homepage</a>
    </main>
</body>
</html>
