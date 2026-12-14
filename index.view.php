<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recommended Books</title>
    <style>
        :root {
            --ink: #172033;
            --muted: #667085;
            --accent: #7957d5;
            --accent-dark: #6242b8;
            --surface: rgba(255, 255, 255, 0.92);
            --line: #e8e4f3;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 48px 20px;
            color: var(--ink);
            font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background:
                radial-gradient(circle at 15% 10%, rgba(121, 87, 213, 0.16), transparent 28rem),
                radial-gradient(circle at 85% 90%, rgba(69, 166, 188, 0.13), transparent 25rem),
                #f7f7fb;
        }

        .book-shell {
            width: min(760px, 100%);
            padding: 38px;
            border: 1px solid rgba(121, 87, 213, 0.10);
            border-radius: 24px;
            background: var(--surface);
            box-shadow: 0 24px 70px rgba(36, 32, 74, 0.12);
            backdrop-filter: blur(12px);
        }

        .eyebrow {
            margin: 0 0 8px;
            color: var(--accent);
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }

        h1 {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(2.2rem, 7vw, 3.8rem);
            line-height: 1;
            letter-spacing: -0.04em;
        }

        h2 {
            margin: 14px 0 28px;
            color: var(--muted);
            font-size: 1rem;
            font-weight: 500;
        }

        ul {
            display: grid;
            gap: 12px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        li {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            align-items: center;
            gap: 18px;
            padding: 18px 20px;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: #fff;
            transition: transform 180ms ease, border-color 180ms ease, box-shadow 180ms ease;
        }

        li:hover {
            transform: translateY(-2px);
            border-color: rgba(121, 87, 213, 0.28);
            box-shadow: 0 12px 30px rgba(36, 32, 74, 0.08);
        }

        .book-copy {
            min-width: 0;
        }

        strong {
            display: block;
            margin-bottom: 5px;
            font-size: 1.05rem;
        }

        .author {
            color: var(--muted);
            font-size: 0.92rem;
        }

        a {
            min-width: 92px;
            padding: 10px 14px;
            border-radius: 999px;
            color: #fff;
            background: var(--accent);
            font-size: 0.88rem;
            font-weight: 800;
            text-align: center;
            text-decoration: none;
            transition: background 180ms ease, transform 180ms ease;
        }

        a:hover {
            background: var(--accent-dark);
            transform: scale(1.03);
        }

        a:focus-visible {
            outline: 3px solid rgba(121, 87, 213, 0.28);
            outline-offset: 3px;
        }

        @media (max-width: 560px) {
            body {
                align-items: start;
                padding: 20px 12px;
            }

            .book-shell {
                padding: 28px 18px;
                border-radius: 18px;
            }

            li {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            a {
                justify-self: start;
            }
        }
    </style>
</head>
<body>
    <main class="book-shell">
        <p class="eyebrow">Pick Your Favorite</p>
        <h1>Recommended Books</h1>
        <h2>Lambda Functions</h2>
        <ul>
        <?php foreach ($filteredBooks as $book) : ?>
            <li>
                <div class="book-copy">
                    <strong><?= htmlspecialchars($book['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                    <span class="author">by <?= htmlspecialchars($book['author'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <a href="<?= htmlspecialchars($book['purchase_link'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">Purchase</a>
            </li>
        <?php endforeach; ?>
        </ul>
    </main>
</body>  
</html>