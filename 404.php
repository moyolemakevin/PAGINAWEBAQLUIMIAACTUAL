<?php http_response_code(404); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>Página no encontrada - Moyoalquimia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;700&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #dce6e9;
            --panel: #e7eef0;
            --text: #183946;
            --muted: #395966;
            --accent: #126777;
            --accent-hover: #0d5160;
            --button-text: #ffffff;
        }
        @media (prefers-color-scheme: dark) {
            :root {
                --bg: #0c1b1c;
                --panel: #14292a;
                --text: #e6f1eb;
                --muted: #afc4be;
                --accent: #86d4bd;
                --accent-hover: #ace6d4;
                --button-text: #102d28;
            }
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: var(--bg);
            color: var(--text);
            font-family: Inter, system-ui, sans-serif;
        }
        main {
            max-width: 520px;
            text-align: center;
            background: var(--panel);
            border-radius: 20px;
            padding: 48px 32px;
            box-shadow: 0 20px 50px rgba(24, 57, 70, 0.12);
        }
        .code {
            font-family: 'Space Grotesk', Inter, sans-serif;
            font-size: clamp(4.5rem, 18vw, 7rem);
            font-weight: 700;
            line-height: 1;
            color: var(--accent);
        }
        h1 {
            font-family: 'Space Grotesk', Inter, sans-serif;
            font-size: 1.6rem;
            margin: 16px 0 8px;
        }
        p {
            color: var(--muted);
            line-height: 1.6;
            margin: 0 0 28px;
        }
        .actions {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }
        a {
            display: inline-block;
            padding: 12px 22px;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            border: 2px solid var(--accent);
            transition: background 0.2s, color 0.2s;
        }
        .primary { background: var(--accent); color: var(--button-text); }
        .primary:hover { background: var(--accent-hover); border-color: var(--accent-hover); }
        .secondary { color: var(--accent); }
        .secondary:hover { background: var(--accent); color: var(--button-text); }
    </style>
</head>
<body>
    <main>
        <div class="code">404</div>
        <h1>Página no encontrada</h1>
        <p>La página que buscas no existe o cambió de dirección.</p>
        <div class="actions">
            <a class="primary" href="/">Ir al inicio</a>
            <a class="secondary" href="/products.php">Ver productos</a>
        </div>
    </main>
</body>
</html>
