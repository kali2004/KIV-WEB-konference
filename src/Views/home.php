<?php use App\Core\View; ?>

<!-- Hero sekce s tématem konference -->
<div class="p-4 p-md-5 mb-4 rounded-3 bg-dark text-white shadow-sm">
    <div class="col-lg-9 px-0">
        <span class="badge bg-primary mb-2">Ročník 2026 · Plzeň</span>
        <h1 class="display-5 fw-bold">Konference moderního softwarového inženýrství a AI</h1>
        <p class="lead my-3 text-light">
            Odborné setkání studentů, vývojářů a výzkumníků zaměřené na architekturu distribuovaných systémů,
            bezpečnost webových aplikací, počítačovou grafiku a praktické nasazení umělé inteligence.
        </p>
        <div class="d-flex flex-wrap gap-2 mt-4">
            <a href="index.php?page=publications" class="btn btn-primary btn-lg">
                Prohlédnout příspěvky
            </a>
            <?php if (!isset($_SESSION['user_id'])): ?>
                <a href="index.php?page=register" class="btn btn-outline-light btn-lg">
                    Registrovat se jako autor
                </a>
            <?php elseif (($_SESSION['role'] ?? '') === 'author'): ?>
                <a href="index.php?page=paper_create" class="btn btn-outline-light btn-lg">
                    Odevzdat nový příspěvek
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Základní údaje o konferenci -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title text-primary">Tématické okruhy</h5>
                <ul class="mb-0 ps-3">
                    <li>Webové architektury a kybernetická bezpečnost</li>
                    <li>Síťové protokoly a distribuované systémy</li>
                    <li>Počítačová grafika a procedurální generování</li>
                    <li>Strojové učení a algoritmická optimalizace</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title text-primary">Požadavky na příspěvky</h5>
                <ul class="mb-0 ps-3">
                    <li>Příspěvek se odevzdává výhradně ve formátu <strong>PDF</strong> (maximální velikost <strong>10 MB</strong>).</li>
                    <li>Povinnou součástí je výstižný název a strukturovaný abstrakt.</li>
                    <li>Autor může svůj článek upravovat či smazat pouze do okamžiku jeho finálního schválení.</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title text-primary">Průběh recenzního řízení</h5>
                <ul class="mb-0 ps-3">
                    <li>Každý článek hodnotí odborní recenzenti na škále <strong>1–5</strong> (originalita, odborná kvalita, relevance).</li>
                    <li>K publikování příspěvku je nutná <strong>alespoň 1 dokončená recenze</strong>.</li>
                    <li>Příspěvek mohou hodnotit všichni recenzenti (i po jeho publikování), dokud není zamítnut.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Hierarchie rolí a pravidla systému -->
<div class="card shadow-sm">
    <div class="card-header bg-light fw-semibold">
        Pravidla a oprávnění v konferenčním systému
    </div>
    <div class="card-body">
        <div class="row g-3 small">
            <div class="col-md-3">
                <strong>Autor (Author)</strong>
                <p class="text-muted mb-0">
                    Může registrovat nové příspěvky s PDF, sledovat stav recenzního řízení a číst hodnocení svých článků.
                </p>
            </div>
            <div class="col-md-3">
                <strong>Recenzent (Reviewer)</strong>
                <p class="text-muted mb-0">
                    Plní recenze přiřazené administrátorem a může dobrovolně ohodnotit jakýkoli cizí nezamítnutý článek.
                </p>
            </div>
            <div class="col-md-3">
                <strong>Administrátor (Admin)</strong>
                <p class="text-muted mb-0">
                    Jmenuje nové recenzenty z řad autorů, přiřazuje úkoly k recenzím a rozhoduje o publikování či zamítnutí článků.
                </p>
            </div>
            <div class="col-md-3">
                <strong>Hlavní správce (Superadmin)</strong>
                <p class="text-muted mb-0">
                    Má nejvyšší oprávnění v systému — jako jediný může jmenovat nové administrátory a spravovat jejich účty.
                </p>
            </div>
        </div>
    </div>
</div>