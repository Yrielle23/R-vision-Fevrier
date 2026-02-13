<div class="row">
    <div class="col-md-12">
        <h2 class="mb-4">
            <i class="bi bi-speedometer2"></i> Mon Dashboard
        </h2>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 style="color: #667eea; font-size: 2.5rem;">
                    <i class="bi bi-bag"></i>
                </h3>
                <h5 class="mt-3"><?= $my_objects_count ?></h5>
                <p class="text-muted mb-0">Mes objets</p>
            </div>
            <div class="card-footer bg-light">
                <a href="/my-objects" class="text-decoration-none">Gérer →</a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 style="color: #764ba2; font-size: 2.5rem;">
                    <i class="bi bi-inbox"></i>
                </h3>
                <h5 class="mt-3"><?= $pending_proposals_count ?></h5>
                <p class="text-muted mb-0">Propositions en attente</p>
            </div>
            <div class="card-footer bg-light">
                <a href="/exchanges" class="text-decoration-none">Voir →</a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 style="color: #10b981; font-size: 2.5rem;">
                    <i class="bi bi-check-circle"></i>
                </h3>
                <h5 class="mt-3"><?= $successful_exchanges_count ?></h5>
                <p class="text-muted mb-0">Échanges effectués</p>
            </div>
            <div class="card-footer bg-light">
                <a href="/exchanges" class="text-decoration-none">Historique →</a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 style="color: #f59e0b; font-size: 2.5rem;">
                    <i class="bi bi-search"></i>
                </h3>
                <h5 class="mt-3">Parcourir</h5>
                <p class="text-muted mb-0">Trouver d'autres objets</p>
            </div>
            <div class="card-footer bg-light">
                <a href="/objects" class="text-decoration-none">Go →</a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-lightning"></i> Accès rapide</h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <a href="/add-object" class="list-group-item list-group-item-action">
                        <i class="bi bi-plus-lg"></i> Ajouter un nouvel objet
                    </a>
                    <a href="/objects" class="list-group-item list-group-item-action">
                        <i class="bi bi-search"></i> Parcourir les objets
                    </a>
                    <a href="/exchanges" class="list-group-item list-group-item-action">
                        <i class="bi bi-arrow-left-right"></i> Gérer les échanges
                    </a>
                    <a href="/my-objects" class="list-group-item list-group-item-action">
                        <i class="bi bi-pencil"></i> Gérer mes objets
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Comment ça marche?</h5>
            </div>
            <div class="card-body">
                <ol class="mb-0">
                    <li>Créez des annonces pour vos objets</li>
                    <li>Parcourez les objets des autres utilisateurs</li>
                    <li>Proposez un échange avec l'un de vos objets</li>
                    <li>Acceptez ou refusez les propositions reçues</li>
                    <li>Profitez de vos nouvel objets!</li>
                </ol>
            </div>
        </div>
    </div>
</div>
