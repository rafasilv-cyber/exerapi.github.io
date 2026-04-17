<?php
// Lê o arquivo de personagens
$response = file_get_contents('personagens.json');

// Converte JSON para array
$data = json_decode($response, true);

// Lista de schemas (personagens)
$personagens = $data['schemas'] ?? [];
$total = count($personagens);

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projeto Digimon</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="page-bg"></div>

<!-- HEADER -->
<header>
    <div class="header-stripe"></div>
    <div class="corner-frame tl"></div>
    <div class="corner-frame tr"></div>
    <div class="corner-frame bl"></div>
    <div class="corner-frame br"></div>

    <div class="header-inner">
        <div class="pixel-ornament">
            <span></span><span></span><span></span>
            <span></span><span></span><span></span>
        </div>

        <div class="sys-label">// System Digimon //</div>

        <h1 class="site-title">
            <span class="word-digital">DIGIMON</span>
        </h1>

        <div class="header-meta">
            ENCYCLOPEDIA:<br>
        </div>

        <div class="header-stats">
            <div class="hstat">
                <span class="hstat-value"><?= $total ?></span>
                <span class="hstat-label">REGISTROS</span>
            </div>
            <div class="hstat">
                <span class="hstat-value">01</span>
                <span class="hstat-label">SERIE</span>
            </div>
            <div class="hstat">
                <span class="hstat-value">97</span>
                <span class="hstat-label">ORIGEM</span>
            </div>
        </div>
    </div>
</header>

<!-- DIVIDER -->
<div class="nav-divider">
    <span class="nd-pip"></span>
    <span class="nd-line"></span>
    <span class="nd-label">LISTA DOS DIGIMONS</span>
    <span class="nd-line-r"></span>
    <span class="nd-pip-r"></span>
</div>

<!-- GRID -->
<div class="wrapper">
    <main class="digi-grid">

    <?php if (empty($personagens)): ?>
        <div class="empty-state">
            NENHUM DIGIMON ENCONTRADO<br>
            VERIFIQUE O ARQUIVO personagens.json
        </div>

    <?php else: ?>
        <?php foreach ($personagens as $i => $digimon):

            $id        = $digimon['id']                          ?? 0;
            $nome      = $digimon['name']                        ?? 'UNKNOWN';
            $imagem    = $digimon['images'][0]['href']           ?? '';
            $level     = $digimon['levels'][0]['level']          ?? 'Unknown';
            $tipo      = $digimon['types'][0]['type']            ?? 'Unknown';
            $atributo  = $digimon['attributes'][0]['attribute']  ?? 'Unknown';
            $release   = $digimon['releaseDate']                 ?? '';
            $fields    = array_slice($digimon['fields']  ?? [], 0, 6);
            $skills    = array_slice($digimon['skills']  ?? [], 0, 6);

            // Descrição
            $descricao = '';
            foreach ($digimon['descriptions'] ?? [] as $desc) {
                if ($desc['language'] === 'en_us') {
                    $descricao = $desc['description'];
                    break;
                }
            }
            if (!$descricao) {
                $descricao = $digimon['descriptions'][0]['description'] ?? '';
            }

            $delay = number_format($i * 0.055, 3) . 's';
        ?>

        <article class="digi-card" style="animation-delay:<?= $delay ?>">
            <div class="card-notch"></div>
            <div class="card-notch-bl"></div>
            <div class="card-header-strip"></div>

            <!-- Imagem -->
            <div class="card-img-zone">
                <?php if ($imagem): ?>
                    <img
                        src="<?= htmlspecialchars($imagem) ?>"
                        alt="<?= htmlspecialchars($nome) ?>"
                        loading="lazy"
                    >
                <?php else: ?>
                    <span style="font-family:'VT323',monospace;color:var(--text-dim);font-size:1rem;letter-spacing:.2em;">NO_IMAGE</span>
                <?php endif; ?>
                <div class="card-watermark">DIGI-<?= str_pad($id, 4, '0', STR_PAD_LEFT) ?></div>
            </div>

            <!-- Corpoooo -->
            <div class="card-body">

                <div class="card-name-row">
                    <div class="card-name"><?= htmlspecialchars($nome) ?></div>
                    <div class="card-id">#<?= str_pad($id, 4, '0', STR_PAD_LEFT) ?></div>
                </div>

                <div class="badge-row">
                    <span class="badge badge-level" data-level="<?= htmlspecialchars($level) ?>"><?= htmlspecialchars($level) ?></span>
                    <span class="badge badge-type"><?= htmlspecialchars($tipo) ?></span>
                    <span class="badge badge-attr" data-attr="<?= htmlspecialchars($atributo) ?>"><?= htmlspecialchars($atributo) ?></span>
                </div>

                <?php if ($descricao): ?>
                <div class="info-panel"><?= htmlspecialchars($descricao) ?></div>
                <?php endif; ?>

                <?php if (!empty($skills)): ?>
                <div class="section-header">
                    <span class="section-label">SKILLS</span>
                    <span class="section-header-line"></span>
                </div>
                <div class="skills-wrap">
                    <?php foreach ($skills as $skill): ?>
                        <span class="skill-chip"><?= htmlspecialchars($skill['skill']) ?></span>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <?php if (!empty($fields)): ?>
                <div class="fields-wrap">
                    <?php foreach ($fields as $field): ?>
                        <?php if (!empty($field['image'])): ?>
                            <img
                                class="field-icon"
                                src="<?= htmlspecialchars($field['image']) ?>"
                                alt="<?= htmlspecialchars($field['field']) ?>"
                                title="<?= htmlspecialchars($field['field']) ?>"
                            >
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

            </div>

            <?php if ($release): ?>
                <div class="release-tag">&copy;<?= htmlspecialchars($release) ?></div>
            <?php endif; ?>

        </article>

        <?php endforeach; ?>
    <?php endif; ?>

    </main>
</div>

<!-- FOOTER do carlão -->
<footer>
    <div class="footer-logo">
        DIGITAL MONSTERS<br>
        WORLD DATABASE SYS
    </div>
    <div class="footer-pips">
        <span></span><span></span><span></span>
    </div>
    <div class="footer-sys">
        DIGI-API // <?= date('Y') ?><br>
        <?= $total ?> ENTRIES LOADED
    </div>
</footer>

</body>
</html>