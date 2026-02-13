<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-body p-4">
                <h2 class="mb-3"><?= htmlspecialchars($object['title']) ?></h2>

                <?php if (!empty($object['photos'])): ?>
                    <div id="photoCarousel" class="carousel slide mb-4">
                        <div class="carousel-inner">
                            <?php foreach ($object['photos'] as $idx => $photo): ?>
                                <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?>">
                                    <img src="<?= htmlspecialchars($photo) ?>" class="d-block w-100" alt="Photo">
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?php if (count($object['photos']) > 1): ?>
                            <button class="carousel-control-prev" type="button" data-bs-target="#photoCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#photoCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div style="height: 400px; background: #e9ecef; display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                        <i class="bi bi-image" style="font-size: 5rem; color: #adb5bd;"></i>
                    </div>
                <?php endif; ?>

                <h5>Description</h5>
                <p><?= nl2br(htmlspecialchars($object['description'])) ?></p>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <h6>Catégorie</h6>
                        <p><span class="badge bg-info"><?= htmlspecialchars($object['category_name']) ?></span></p>
                    </div>
                    <div class="col-md-6">
                        <h6>Prix estimatif</h6>
                        <p><strong><?= number_format($object['estimated_price'], 2) ?> €</strong></p>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <h6>Propriétaire</h6>
                        <p><?= htmlspecialchars($object['username']) ?></p>
                    </div>
                    <div class="col-md-6">
                        <h6>Ajouté le</h6>
                        <p><?= (new DateTime($object['created_at']))->format('d/m/Y à H:i') ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Historique d'échange -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-history"></i> Historique d'appartenance
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($history)): ?>
                    <p class="text-muted">Cet objet n'a pas encore changé de propriétaire.</p>
                <?php else: ?>
                    <div class="timeline">
                        <?php foreach ($history as $idx => $record): ?>
                            <div class="timeline-item mb-3 pb-3 <?= $idx !== count($history) - 1 ? 'border-bottom' : '' ?>">
                                <div class="d-flex">
                                    <div class="badge badge-primary me-3" style="height: 30px; width: 30px; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-arrow-left-right"></i>
                                    </div>
                                    <div>
                                        <p class="mb-1">
                                            <strong><?= htmlspecialchars($record['from_user']) ?></strong> 
                                            <i class="bi bi-arrow-right"></i> 
                                            <strong><?= htmlspecialchars($record['to_user']) ?></strong>
                                        </p>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar"></i> 
                                            <?= (new DateTime($record['exchange_date']))->format('d/m/Y à H:i') ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card sticky-top" style="top: 20px;">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-arrow-left-right"></i> Proposer un échange
                </h5>
            </div>
            <div class="card-body">
                <?php if ($object['owner_id'] == ($_SESSION['user_id'] ?? 0)): ?>
                    <p class="text-muted">C'est votre objet, vous ne pouvez pas l'échanger avec vous-même.</p>
                <?php else: ?>
                    <form method="POST" action="/propose-exchange/<?= $object['id'] ?>">
                        <div class="mb-3">
                            <label for="proposed_object_id" class="form-label">Quel objet voulez-vous proposer en échange?</label>
                            <select class="form-select" id="proposed_object_id" name="proposed_object_id" required>
                                <option value="">-- Sélectionnez un objet --</option>
                                <?php foreach ($my_objects as $obj): ?>
                                    <option value="<?= $obj['id'] ?>">
                                        <?= htmlspecialchars($obj['title']) ?>
                                        (<?= number_format($obj['estimated_price'], 2) ?> €)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <?php if (empty($my_objects)): ?>
                            <p class="text-muted small">
                                <i class="bi bi-info-circle"></i> Vous devez d'abord créer un objet pour proposer un échange.
                            </p>
                        <?php endif; ?>

                        <button type="submit" class="btn btn-primary w-100" <?= empty($my_objects) ? 'disabled' : '' ?>>
                            <i class="bi bi-check-lg"></i> Proposer l'échange
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
