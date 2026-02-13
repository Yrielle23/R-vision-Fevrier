<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="mb-4">
            <i class="bi bi-search"></i> Parcourir les objets
        </h2>

        <div class="card">
            <div class="card-body p-4">
                <form method="GET" action="/objects" class="row g-3">
                    <div class="col-md-6">
                        <input type="text" class="form-control" name="search" placeholder="Rechercher par titre..."
                               value="<?= htmlspecialchars($search) ?>">
                    </div>

                    <div class="col-md-4">
                        <select class="form-select" name="category">
                            <option value="">-- Toutes les catégories --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $category ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Rechercher
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php if (empty($objects)): ?>
    <div class="row">
        <div class="col-md-12">
            <div class="alert alert-info text-center">
                <i class="bi bi-info-circle"></i> Aucun objet disponible pour le moment.
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="row">
        <?php foreach ($objects as $object): ?>
            <div class="col-md-4 mb-4">
                <div class="card object-card h-100">
                    <?php if (!empty($object['photos'])): ?>
                        <img src="<?= htmlspecialchars(explode(',', $object['photos'])[0]) ?>" class="card-img-top" alt="<?= htmlspecialchars($object['title']) ?>">
                    <?php else: ?>
                        <div style="height: 250px; background: #e9ecef; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-image" style="font-size: 3rem; color: #adb5bd;"></i>
                        </div>
                    <?php endif; ?>
                    
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= htmlspecialchars($object['title']) ?></h5>
                        
                        <p class="card-text text-muted small">
                            <?= htmlspecialchars(substr($object['description'], 0, 80)) ?>...
                        </p>

                        <div class="mb-2">
                            <span class="badge bg-info"><?= htmlspecialchars($object['category_name']) ?></span>
                        </div>

                        <div class="mb-2">
                            <small class="text-muted">
                                <i class="bi bi-person"></i> <?= htmlspecialchars($object['username']) ?>
                            </small>
                        </div>

                        <div class="mb-3 mt-auto">
                            <small class="text-muted">
                                <i class="bi bi-tag"></i> <?= number_format($object['estimated_price'], 2) ?> €
                            </small>
                        </div>

                        <a href="/object-detail/<?= $object['id'] ?>" class="btn btn-primary w-100">
                            <i class="bi bi-eye"></i> Voir les détails
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
