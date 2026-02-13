<div class="row">
    <div class="col-md-12">
        <h2 class="mb-4">
            <i class="bi bi-arrow-left-right"></i> Gérer mes échanges
        </h2>
    </div>
</div>

<!-- Propositions reçues -->
<div class="row mb-5">
    <div class="col-md-12">
        <h4 class="mb-3">
            <i class="bi bi-inbox"></i> Propositions reçues
        </h4>
    </div>
</div>

<?php if (empty($received_proposals)): ?>
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Vous n'avez pas de propositions reçues pour le moment.
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="row mb-5">
        <?php foreach ($received_proposals as $proposal): ?>
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-person"></i> De: <strong><?= htmlspecialchars($proposal['proposer_name']) ?></strong>
                        </h5>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <h6>Votre objet:</h6>
                                <p class="mb-0">
                                    <a href="/object-detail/<?= $proposal['object_id'] ?>">
                                        <?= htmlspecialchars($proposal['object_title']) ?>
                                    </a>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <h6>Objet proposé:</h6>
                                <p class="mb-0">
                                    <a href="/object-detail/<?= $proposal['proposed_id'] ?>">
                                        <?= htmlspecialchars($proposal['proposed_title']) ?>
                                    </a>
                                </p>
                            </div>
                        </div>

                        <div class="mt-3 mb-0">
                            <small class="text-muted">
                                <i class="bi bi-clock"></i> 
                                <?= (new DateTime($proposal['created_at']))->format('d/m/Y à H:i') ?>
                            </small>
                        </div>

                        <div class="mt-3 text-center">
                            <?php if ($proposal['status'] === 'pending'): ?>
                                <form method="POST" style="display: inline;">
                                    <button formaction="/accept-proposal/<?= $proposal['id'] ?>" class="btn btn-success btn-sm">
                                        <i class="bi bi-check-lg"></i> Accepter
                                    </button>
                                </form>
                                <form method="POST" style="display: inline;">
                                    <button formaction="/reject-proposal/<?= $proposal['id'] ?>" class="btn btn-danger btn-sm">
                                        <i class="bi bi-x-lg"></i> Refuser
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="badge bg-<?= $proposal['status'] === 'accepted' ? 'success' : 'danger' ?>">
                                    <?= ucfirst($proposal['status']) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<hr class="my-5">

<!-- Propositions envoyées -->
<div class="row mb-5">
    <div class="col-md-12">
        <h4 class="mb-3">
            <i class="bi bi-send"></i> Propositions envoyées
        </h4>
    </div>
</div>

<?php if (empty($sent_proposals)): ?>
    <div class="row">
        <div class="col-md-12">
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Vous n'avez pas encore proposé d'échange.
                <a href="/objects">Parcourir les objets</a> pour en proposer.
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="row">
        <?php foreach ($sent_proposals as $proposal): ?>
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-person"></i> À: <strong><?= htmlspecialchars($proposal['owner_name']) ?></strong>
                        </h5>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <h6>Son objet:</h6>
                                <p class="mb-0">
                                    <a href="/object-detail/<?= $proposal['object_id'] ?>">
                                        <?= htmlspecialchars($proposal['object_title']) ?>
                                    </a>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <h6>Votre objet proposé:</h6>
                                <p class="mb-0">
                                    <a href="/object-detail/<?= $proposal['proposed_id'] ?>">
                                        <?= htmlspecialchars($proposal['proposed_title']) ?>
                                    </a>
                                </p>
                            </div>
                        </div>

                        <div class="mt-3 mb-0">
                            <small class="text-muted">
                                <i class="bi bi-clock"></i> 
                                <?= (new DateTime($proposal['created_at']))->format('d/m/Y à H:i') ?>
                            </small>
                        </div>

                        <div class="mt-3 text-center">
                            <span class="badge bg-<?= $proposal['status'] === 'accepted' ? 'success' : ($proposal['status'] === 'rejected' ? 'danger' : 'primary') ?>">
                                <?= ucfirst($proposal['status'] === 'pending' ? 'En attente' : ($proposal['status'] === 'accepted' ? 'Acceptée' : 'Refusée')) ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
