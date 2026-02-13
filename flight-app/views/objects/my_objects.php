<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-bag"></i> Mes objets</h2>
            <a href="/add-object" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Ajouter un objet
            </a>
        </div>
    </div>
</div>

<?php if (empty($objects)): ?>
    <div class="row">
        <div class="col-md-12">
            <div class="alert alert-info text-center">
                <i class="bi bi-info-circle"></i> Vous n'avez pas encore d'objet. 
                <a href="/add-object">Ajouter votre premier objet</a>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="row">
        <?php foreach ($objects as $object): ?>
            <div class="col-md-4 mb-4">
                <div class="card object-card">
                    <?php if (!empty($object['photos'])): ?>
                        <img src="<?= htmlspecialchars(explode(',', $object['photos'])[0]) ?>" class="card-img-top" alt="<?= htmlspecialchars($object['title']) ?>">
                    <?php else: ?>
                        <div style="height: 250px; background: #e9ecef; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-image" style="font-size: 3rem; color: #adb5bd;"></i>
                        </div>
                    <?php endif; ?>
                    
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($object['title']) ?></h5>
                        <p class="card-text text-muted"><?= htmlspecialchars(substr($object['description'], 0, 100)) ?>...</p>
                        
                        <div class="mb-2">
                            <span class="badge bg-info"><?= htmlspecialchars($object['category_name']) ?></span>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="bi bi-tag"></i> <?= number_format($object['estimated_price'], 2) ?> €
                            </small>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="/edit-object/<?= $object['id'] ?>" class="btn btn-sm btn-warning flex-grow-1">
                                <i class="bi bi-pencil"></i> Modifier
                            </a>
                            <button class="btn btn-sm btn-danger flex-grow-1" onclick="if(confirm('Êtes-vous sûr?')) window.location='/delete-object/<?= $object['id'] ?>'">
                                <i class="bi bi-trash"></i> Supprimer
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
