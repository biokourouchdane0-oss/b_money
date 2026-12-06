<!doctype html>
<html lang="fr">
<head>
@include('partials.pwa-head')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mon espace · B Money</title>
    <style>
        :root{--ink:#14271d;--green:#08784e;--mint:#e8f5ed;--muted:#6a7b71;--line:#e5ece7;--surface:#fff;--canvas:#f5f8f6;--amber:#fff6df;--red:#a43e25}
        *{box-sizing:border-box}body{margin:0;background:var(--canvas);font:15px/1.5 Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif;color:var(--ink)}a{color:var(--green)}
        .top{background:var(--surface);border-bottom:1px solid var(--line);padding:16px max(22px,calc((100vw - 1120px)/2));display:flex;gap:18px;justify-content:space-between;align-items:center}.brand{font-size:22px;font-weight:850;letter-spacing:-1px;color:var(--green);text-decoration:none}.top form{margin:0}.top button{border:0;background:none;color:var(--green);font-weight:700;cursor:pointer;font-size:14px}
        .wrap{max-width:1120px;margin:34px auto;padding:0 22px}.eyebrow{font-size:11px;letter-spacing:1.5px;font-weight:800;color:var(--green);text-transform:uppercase}.muted{color:var(--muted)}
        .hero{background:linear-gradient(125deg,#08784e,#075d3e);color:white;padding:28px 32px;border-radius:22px;display:flex;gap:20px;justify-content:space-between;align-items:center;box-shadow:0 16px 34px #08784e1c}.hero small{opacity:.78}.hero h1{margin:6px 0;font-size:clamp(27px,4vw,38px);letter-spacing:-1.2px}.number{font-size:14px}.status-pill,.tag{display:inline-block;padding:7px 11px;border-radius:40px;background:var(--mint);color:var(--green);font-size:12px;font-weight:750;white-space:nowrap}.hero .status-pill{background:#ffffff20;color:white}
        .notice{padding:13px 16px;border-radius:12px;margin:16px 0}.notice.ok{background:var(--mint);color:var(--green)}.notice.warn{background:var(--amber);color:#614e0c}.notice.error{background:#fff0ec;color:var(--red)}
        .grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin:18px 0}.card{background:var(--surface);border:1px solid var(--line);border-radius:18px;padding:22px;min-width:0}.card h2{font-size:18px;margin:0 0 6px;letter-spacing:-.3px}.card p{margin:0 0 15px}.field{display:block;margin:14px 0 6px;font-size:13px;font-weight:700}.input{width:100%;border:1px solid #d7e2da;border-radius:10px;padding:12px 13px;font:inherit;background:white}.input:focus{outline:3px solid #08784e25;border-color:var(--green)}.help{font-size:12px;color:var(--muted);margin-top:6px}.send{margin-top:16px;border:0;border-radius:10px;background:var(--green);color:white;padding:12px 17px;font:inherit;font-weight:750;cursor:pointer}.send:hover{background:#066542}.scan{margin-top:10px;border:1px solid #d7e2da;border-radius:9px;background:white;color:var(--green);padding:9px 12px;font:inherit;font-size:13px;font-weight:700;cursor:pointer}.scanner{display:block;width:100%;max-height:280px;object-fit:cover;border-radius:12px;margin-top:12px;background:#10251c}.scanner[hidden]{display:none}.error-text{color:var(--red);font-size:12px;margin-top:5px}.disabled{opacity:.72}
        .qr-layout{display:flex;gap:18px;align-items:center}.qr{width:150px;height:150px;background:#fff;border:1px solid var(--line);border-radius:14px;display:grid;place-items:center;flex:0 0 150px}.qr img{width:136px;height:136px}.qr-info{min-width:0}.wallet-number{font-weight:800;font-size:18px;overflow-wrap:anywhere}.download{display:inline-flex;margin-top:12px;padding:9px 12px;border-radius:9px;background:var(--mint);font-size:13px;font-weight:700;text-decoration:none}
        .history{margin-top:18px}.table-scroll{overflow:auto}.row{display:grid;grid-template-columns:minmax(180px,1fr) minmax(130px,.7fr) minmax(110px,.5fr);gap:12px;align-items:center;border-top:1px solid #edf1ee;padding:14px 0}.transaction-row:first-of-type{margin-top:12px}.who{font-weight:700}.meta{font-size:12px;color:var(--muted);overflow-wrap:anywhere}.amount{text-align:right;font-weight:800;white-space:nowrap}.money-in{color:var(--green)}.money-out{color:var(--ink)}.empty{color:var(--muted);padding:25px 8px;text-align:center}.pagination{padding-top:14px}.personal-id{margin:20px 0;color:var(--muted);font-size:13px}
        @media(max-width:720px){.wrap{margin:24px auto}.grid{grid-template-columns:1fr}.hero{align-items:flex-start;flex-direction:column;padding:24px}.transaction-row{grid-template-columns:1fr auto;gap:5px}.transaction-row .meta{grid-column:1/-1;grid-row:2}.amount{grid-column:2;grid-row:1}.qr-layout{align-items:flex-start;flex-direction:column}}
    </style>
</head>
<body>
<header class="top navbar bg-white shadow-sm">
    <a class="brand" href="{{ route('home') }}">b•money.</a>
    <span>{{ $user->name }}</span>
    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Se déconnecter</button></form>
</header>

<main class="wrap container">
    <p class="eyebrow">Mon espace B Money</p>
    @if (session('status'))<div class="notice ok alert alert-success" role="status">{{ session('status') }}</div>@endif
    @if (session('error'))<div class="notice error alert alert-danger" role="alert">{{ session('error') }}</div>@endif
    @if ($errors->has('transfer'))<div class="notice error alert alert-danger" role="alert">{{ $errors->first('transfer') }}</div>@endif
    @if ($user->account_status !== 'active')
        <div class="notice warn alert alert-warning">Ton compte est en attente de vérification. Les transferts sont disponibles après validation par l’administration.</div>
    @endif

    <section class="hero shadow-sm">
        <div><small>SOLDE DISPONIBLE</small><h1>{{ number_format($user->wallet?->balance_minor ?? 0, 0, ',', ' ') }} {{ $user->wallet?->currency ?? 'XOF' }}</h1><div class="number">Numéro B Money · {{ $user->wallet?->number ?? 'En préparation' }}</div></div>
        <span class="status-pill">{{ $user->account_status === 'active' ? 'Compte actif' : ($user->account_status === 'suspended' ? 'Compte suspendu' : 'Vérification en cours') }}</span>
    </section>

    <section class="grid" aria-label="Services du portefeuille">
        <article class="card shadow-sm">
            <h2>Envoyer de l’argent</h2>
            <p class="muted">Transfert interne instantané vers un portefeuille B Money actif.</p>
            @if ($user->account_status === 'active')
                <form method="POST" action="{{ route('client.transfer') }}">
                    @csrf
                    <label class="field" for="recipient_number">Numéro B Money du destinataire</label>
                    <input class="input form-control" id="recipient_number" name="recipient_number" type="tel" inputmode="tel" autocomplete="off" value="{{ old('recipient_number') }}" placeholder="+221…" required maxlength="24" aria-describedby="recipient-help">
                    @error('recipient_number')<div class="error-text">{{ $message }}</div>@enderror
                    <div class="help" id="recipient-help">Scanne son QR code ou saisis le numéro associé à son compte.</div>
                    <button class="scan btn btn-outline-success" type="button" id="scan-qr">Scanner un QR code</button>
                    <video class="scanner" id="qr-camera" playsinline muted hidden aria-label="Aperçu de la caméra pour scanner un QR code"></video>
                    <label class="field" for="amount">Montant à envoyer (XOF)</label>
                    <input class="input form-control" id="amount" name="amount" type="number" inputmode="numeric" min="1" max="100000000" step="1" value="{{ old('amount') }}" placeholder="Ex. 5000" required>
                    @error('amount')<div class="error-text">{{ $message }}</div>@enderror
                    <label class="field" for="message">Message au destinataire (facultatif)</label>
                    <input class="input form-control" id="message" name="message" type="text" maxlength="160" value="{{ old('message') }}" placeholder="Ex. Partage du déjeuner">
                    @error('message')<div class="error-text">{{ $message }}</div>@enderror
                    <button class="send btn btn-success" type="submit">Envoyer le transfert</button>
                    <div class="help">Le transfert est enregistré dans l’historique des deux comptes avec la date, l’heure et sa référence.</div>
                </form>
            @else
                <p class="tag badge rounded-pill disabled">Validation du compte requise</p>
            @endif
        </article>

        <article class="card shadow-sm">
            <h2>Mon QR B Money</h2>
            <p class="muted">Partage ce code pour indiquer ton numéro de portefeuille.</p>
            <div class="qr-layout">
                <div class="qr"><img src="{{ route('client.qr') }}" alt="QR code contenant le numéro B Money {{ $user->wallet?->number }}"></div>
                <div class="qr-info"><div class="wallet-number">{{ $user->wallet?->number ?? 'QR indisponible' }}</div><div class="help">Le QR code contient uniquement le numéro. Il ne déclenche aucun paiement.</div><a class="download" href="{{ route('client.qr', ['download' => 1]) }}">Télécharger le QR code</a></div>
            </div>
            <hr style="border:0;border-top:1px solid var(--line);margin:22px 0">
            <h2>Dépôt de test avec KKiaPay</h2>
            <p class="muted">Mode Sandbox : les paiements sont fictifs. Le portefeuille est crédité uniquement après vérification côté serveur par KKiaPay.</p>
            @if ($user->account_status === 'active' && $kkiapayConfigured)
                <form id="kkiapay-deposit-form" method="POST" action="{{ route('client.deposit.start') }}">
                    @csrf
                    <label class="field" for="deposit-amount">Montant à simuler ({{ $user->wallet?->currency ?? 'XOF' }})</label>
                    <input class="input form-control" id="deposit-amount" name="amount" type="number" inputmode="numeric" min="1" max="100000000" step="1" placeholder="Ex. 5000" required>
                    <button class="send btn btn-success" id="deposit-submit" type="submit">Ouvrir le paiement Sandbox</button>
                </form>
                <div class="help">Tu peux choisir le paiement par carte ou Mobile Money dans la fenêtre KKiaPay.</div>
                <div id="deposit-message" class="notice" role="status" aria-live="polite" hidden></div>
            @elseif ($user->account_status === 'active')
                <div class="notice warn alert alert-warning">Ajoute les trois clés KKiaPay Sandbox dans ton fichier local <code>.env</code> pour activer la simulation. Ne partage jamais les clés privées ou secrètes.</div>
            @else
                <span class="tag">Validation du compte requise</span>
            @endif
            <hr style="border:0;border-top:1px solid var(--line);margin:22px 0">
            <h2>Retrait</h2>
            <p class="muted">Les retraits ne sont pas encore connectés à KKiaPay.</p>
            <span class="tag">Non disponible pour le moment</span>
        </article>
    </section>

    <section class="card history shadow-sm">
        <h2>Historique des transactions</h2>
        <p class="muted">Les transferts reçus et envoyés apparaissent automatiquement ici.</p>
        <div class="table-scroll">
            @forelse ($transactions as $transaction)
                @php($isIncoming = $transaction->recipient_id === $user->id)
                @php($isDeposit = $transaction->type === 'deposit')
                <div class="transaction-row">
                    <div><div class="who">{{ $isDeposit ? 'Dépôt KKiaPay' : ($isIncoming ? 'Reçu de '.($transaction->sender?->name ?? 'un compte B Money') : 'Envoyé à '.($transaction->recipient?->name ?? 'un compte B Money')) }}</div>@if ($transaction->description)<div class="meta">{{ $isDeposit ? $transaction->description : 'Message : '.$transaction->description }}</div>@endif</div>
                    <div class="meta">{{ $transaction->created_at->format('d/m/Y · H:i') }}<br>Réf. {{ $transaction->reference }} · {{ __('b-money.transaction_status.'.$transaction->status) }}</div>
                    <div class="amount {{ $isIncoming ? 'money-in' : 'money-out' }}">{{ $isIncoming ? '+' : '−' }} {{ number_format($transaction->amount_minor, 0, ',', ' ') }} {{ $transaction->currency }}</div>
                </div>
            @empty
                <div class="empty">Aucune transaction pour le moment.</div>
            @endforelse
        </div>
        <div class="pagination">{{ $transactions->links() }}</div>
    </section>

    <p class="personal-id">ID personnel : <strong>{{ $user->personal_id }}</strong></p>
</main>
<script>
(() => {
    const scanButton = document.getElementById('scan-qr');
    const recipientInput = document.getElementById('recipient_number');
    const video = document.getElementById('qr-camera');
    if (!scanButton || !recipientInput || !video) return;

    let stream;
    let scanning = false;
    const stopCamera = () => {
        scanning = false;
        stream?.getTracks().forEach((track) => track.stop());
        stream = undefined;
        video.hidden = true;
    };

    scanButton.addEventListener('click', async () => {
        if (!('BarcodeDetector' in window) || !navigator.mediaDevices?.getUserMedia) {
            alert('Le scan QR n’est pas pris en charge par ce navigateur. Saisis le numéro B Money manuellement.');
            return;
        }

        try {
            const detector = new BarcodeDetector({ formats: ['qr_code'] });
            stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' }, audio: false });
            video.srcObject = stream;
            video.hidden = false;
            await video.play();
            scanning = true;
            scanButton.textContent = 'Caméra active · viser le QR';

            const detect = async () => {
                if (!scanning) return;
                try {
                    const codes = await detector.detect(video);
                    const value = codes[0]?.rawValue?.trim();
                    if (value && /^\+?[0-9]{7,23}$/.test(value)) {
                        recipientInput.value = value;
                        recipientInput.dispatchEvent(new Event('input', { bubbles: true }));
                        scanButton.textContent = 'Numéro B Money scanné';
                        stopCamera();
                        return;
                    }
                } catch (_) {
                    // La caméra peut ne pas avoir fourni d’image exploitable à cette frame.
                }
                window.setTimeout(detect, 250);
            };
            detect();
        } catch (_) {
            stopCamera();
            alert('Impossible d’ouvrir la caméra. Autorise son accès ou saisis le numéro manuellement.');
        }
    });

    window.addEventListener('pagehide', stopCamera);
})();
</script>
@if ($kkiapayConfigured && $user->account_status === 'active')
<script src="https://cdn.kkiapay.me/k.js"></script>
<script>
(() => {
    const form = document.getElementById('kkiapay-deposit-form');
    const message = document.getElementById('deposit-message');
    const submit = document.getElementById('deposit-submit');
    if (!form || !message || !submit) return;

    let busy = false;
    const showMessage = (text, ok = false) => {
        message.textContent = text;
        message.className = `notice ${ok ? 'ok' : 'error'}`;
        message.hidden = false;
    };
    const csrf = form.querySelector('input[name="_token"]')?.value;

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (busy) return;
        busy = true;
        submit.disabled = true;
        submit.textContent = 'Préparation du paiement…';
        message.hidden = true;

        try {
            const startResponse = await fetch(form.action, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: new FormData(form),
            });
            const payment = await startResponse.json();
            if (!startResponse.ok) throw new Error(payment.message || payment.errors?.amount?.[0] || 'Impossible de préparer le paiement.');
            if (typeof window.openKkiapayWidget !== 'function') throw new Error('Le module KKiaPay ne s’est pas chargé. Recharge la page et réessaie.');

            window.addSuccessListener(async (result) => {
                const providerId = result?.transactionId || result?.transaction_id;
                if (!providerId) {
                    showMessage('KKiaPay n’a pas renvoyé de référence de paiement. Aucun solde n’a été crédité.');
                    busy = false;
                    submit.disabled = false;
                    submit.textContent = 'Réessayer le paiement Sandbox';
                    return;
                }

                showMessage('Paiement reçu par KKiaPay ; vérification sécurisée en cours…', true);
                try {
                    const confirmResponse = await fetch(payment.confirm_url, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                        body: JSON.stringify({ provider_transaction_id: providerId }),
                    });
                    const confirmation = await confirmResponse.json();
                    if (!confirmResponse.ok || !confirmation.ok) throw new Error(confirmation.message || 'Le paiement reste en attente de vérification.');
                    showMessage(confirmation.message, true);
                    window.setTimeout(() => window.location.reload(), 1200);
                } catch (error) {
                    showMessage(error instanceof TypeError ? 'Impossible de joindre B Money pour vérifier le paiement. Le dépôt reste en attente.' : (error.message || 'Vérification impossible. Le dépôt reste en attente.'));
                    busy = false;
                    submit.disabled = false;
                    submit.textContent = 'Réessayer le paiement Sandbox';
                }
            });

            window.addFailedListener((error) => {
                showMessage('Le paiement Sandbox a échoué ou a été annulé. Aucun solde n’a été crédité.');
                busy = false;
                submit.disabled = false;
                submit.textContent = 'Réessayer le paiement Sandbox';
            });

            submit.textContent = 'Paiement KKiaPay ouvert';
            window.openKkiapayWidget({
                amount: Number(payment.amount),
                key: payment.key,
                sandbox: true,
                partnerId: payment.reference,
                data: payment.reference,
                position: 'center',
                theme: '#08784e',
                name: payment.name,
                email: payment.email,
                phone: payment.phone,
                paymentmethod: ['momo', 'card'],
            });
        } catch (error) {
            showMessage(error instanceof TypeError ? 'Impossible de contacter B Money. Vérifie ta connexion et réessaie.' : (error.message || 'Une erreur est survenue. Réessaie.'));
            busy = false;
            submit.disabled = false;
            submit.textContent = 'Ouvrir le paiement Sandbox';
        }
    });
})();
</script>
@endif
</body>
</html>
