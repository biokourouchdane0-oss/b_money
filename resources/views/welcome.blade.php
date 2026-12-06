<!doctype html>
<html lang="fr">
<head>
    @include('partials.pwa-head')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>B Money — L’argent avance avec vous</title>
    <style>
        :root{--bm-green:#08784e;--bm-dark:#10251c;--bm-mint:#e7f5ee;--bm-lime:#c8f36a;--bm-muted:#62746a}
        body{background:#fbfdfb;color:var(--bm-dark);font-family:Inter,system-ui,-apple-system,"Segoe UI",sans-serif}
        .navbar{backdrop-filter:blur(14px)}.brand-mark{color:var(--bm-green);font-weight:850;letter-spacing:-1.5px;font-size:1.55rem}.brand-mark span{color:var(--bm-lime)}
        .hero-wrap{padding-top:4.5rem;padding-bottom:5rem}.hero-title{font-size:clamp(3rem,6.5vw,5.6rem);letter-spacing:-.065em;line-height:.98;max-width:690px}.hero-copy{color:var(--bm-muted);font-size:1.15rem;max-width:550px}.eyebrow{color:var(--bm-green);font-size:.75rem;font-weight:800;letter-spacing:.15em;text-transform:uppercase}
        .hero-art{position:relative;min-height:430px;border-radius:2rem;background:linear-gradient(145deg,#e7f5ee,#d6eddf);overflow:hidden;padding:2rem;isolation:isolate}.hero-art:before{content:"";position:absolute;right:-65px;top:-75px;width:320px;height:320px;border-radius:50%;background:var(--bm-lime);opacity:.8;z-index:-1}.wallet-card{max-width:365px;transform:rotate(-4deg);border:1px solid #fff;box-shadow:0 28px 65px #10251c1c}.activity-card{position:absolute;width:min(285px,78%);right:1.2rem;bottom:1.5rem;transform:rotate(2deg);box-shadow:0 22px 50px #10251c1c}.money-big{font-size:2rem;font-weight:850;letter-spacing:-.05em}.activity-line{display:flex;justify-content:space-between;gap:12px;font-size:.86rem;margin-top:1rem}.activity-line small{color:var(--bm-muted)}.feature-card{border:1px solid #e5ece7;border-radius:1.2rem;transition:transform .2s,box-shadow .2s}.feature-card:hover{transform:translateY(-4px);box-shadow:0 15px 35px #10251c12}.feature-icon{width:46px;height:46px;border-radius:15px;background:var(--bm-mint);color:var(--bm-green);display:grid;place-items:center;font-size:1.3rem}.text-bm-muted{color:var(--bm-muted)}.btn-success{--bs-btn-bg:var(--bm-green);--bs-btn-border-color:var(--bm-green);--bs-btn-hover-bg:#066542;--bs-btn-hover-border-color:#066542}.install-cta[hidden]{display:none!important}.install-info{background:var(--bm-mint);border-radius:1.25rem}.footer{border-top:1px solid #e5ece7;color:var(--bm-muted);font-size:.8rem}
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container py-2">
        <a href="{{ route('home') }}" class="navbar-brand brand-mark">b<span>•</span>money.</a>
        <div class="d-flex align-items-center gap-2 ms-auto">
            <button class="btn btn-outline-success rounded-pill px-3 install-cta" data-install-bmoney type="button" hidden>Installer</button>
            <a class="btn btn-success rounded-pill px-4" href="{{ route('login') }}">Se connecter</a>
        </div>
    </div>
</nav>

<main>
    <section class="container hero-wrap">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2 mb-3">Votre argent, en mouvement</span>
                <h1 class="hero-title fw-bold mb-4">Salut, votre argent mérite d’aller plus loin.</h1>
                <p class="hero-copy mb-4">Avec B Money, envoyez et recevez de l’argent simplement depuis un espace pensé pour vous.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a class="btn btn-success btn-lg rounded-pill px-4" href="{{ route('register') }}">Créer mon compte <span aria-hidden="true">→</span></a>
                    <a class="btn btn-outline-secondary btn-lg rounded-pill px-4" href="#services">Découvrir B Money</a>
                </div>
                <div class="d-flex flex-wrap gap-4 mt-4 small text-bm-muted">
                    <span>✓ Historique clair</span><span>✓ QR code personnel</span><span>✓ Compte protégé</span>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-art">
                    <div class="card wallet-card rounded-4 p-4 bg-white">
                        <div class="d-flex justify-content-between align-items-center"><span class="small fw-bold text-uppercase text-bm-muted">Votre portefeuille</span><span class="badge rounded-pill bg-success-subtle text-success">● Actif</span></div>
                        <div class="money-big mt-4">125 500 <span class="fs-6 text-bm-muted">FCFA</span></div>
                        <div class="d-flex justify-content-between align-items-center mt-4 small text-bm-muted"><span>Numéro B Money</span><span>•••• 2481</span></div>
                    </div>
                    <div class="card activity-card rounded-4 p-4 bg-white border-0">
                        <div class="fw-bold">Activité récente</div>
                        <div class="activity-line"><span>↙ <strong>Transfert reçu</strong><br><small>Aminata · 14:32</small></span><strong class="text-success">+ 25 000</strong></div>
                        <div class="activity-line"><span>↗ <strong>Paiement envoyé</strong><br><small>Marché Central · 12:08</small></span><strong>− 4 500</strong></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container py-5" id="services">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div><div class="eyebrow">Tout au même endroit</div><h2 class="display-6 fw-bold mt-2 mb-0">Votre quotidien, plus simple.</h2></div>
            <a class="link-success fw-semibold" href="{{ route('admin.home') }}">Accès administration →</a>
        </div>
        <div class="row g-4">
            <div class="col-md-4"><article class="card feature-card h-100 p-4"><div class="feature-icon">↗</div><h3 class="h5 fw-bold mt-4">Envoyez & recevez</h3><p class="text-bm-muted mb-0">Retrouvez vos transferts avec le destinataire, l’heure et une référence unique.</p></article></div>
            <div class="col-md-4"><article class="card feature-card h-100 p-4"><div class="feature-icon">▦</div><h3 class="h5 fw-bold mt-4">Votre QR B Money</h3><p class="text-bm-muted mb-0">Partagez votre numéro de portefeuille avec un QR code personnel.</p></article></div>
            <div class="col-md-4"><article class="card feature-card h-100 p-4" id="securite"><div class="feature-icon">◈</div><h3 class="h5 fw-bold mt-4">Un compte protégé</h3><p class="text-bm-muted mb-0">Connexion sécurisée, contrôle des comptes et historique détaillé.</p></article></div>
        </div>
    </section>

    <section class="container py-5">
        <div class="install-info p-4 p-md-5 d-flex flex-column flex-md-row justify-content-between gap-3 align-items-md-center">
            <div><div class="eyebrow">Toujours à portée de main</div><h2 class="h3 fw-bold mt-2 mb-2">Installe B Money sur ton téléphone</h2><p class="text-bm-muted mb-0">Android : menu du navigateur → Installer l’application. iPhone : Safari → Partager → Sur l’écran d’accueil.</p></div>
            <button class="btn btn-success rounded-pill px-4 py-2 install-cta" data-install-bmoney type="button" hidden>Installer B Money</button>
        </div>
    </section>
</main>

<footer class="footer mt-5 py-4"><div class="container d-flex flex-column flex-md-row justify-content-between gap-2"><span>B Money · L’argent avance avec vous.</span><span>Prototype : les montants de présentation sont illustratifs.</span></div></footer>
</body>
</html>
