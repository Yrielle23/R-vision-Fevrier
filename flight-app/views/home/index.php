<div class="hero">
    <h1 class="mb-4">
        <i class="bi bi-arrow-left-right" style="font-size: 2.5rem;"></i>
    </h1>
    <h2 class="mb-3">Bienvenue sur Takalo-takalo</h2>
    <p class="lead mb-4">La plateforme d'échange d'objets pour tous!</p>
    <a href="/register" class="btn btn-light btn-lg me-2">
        <i class="bi bi-person-plus"></i> S'inscrire
    </a>
    <a href="/login" class="btn btn-outline-light btn-lg">
        <i class="bi bi-box-arrow-in-right"></i> Se connecter
    </a>
</div>

<div class="container my-5">
    <div class="row mb-5">
        <div class="col-md-4 text-center">
            <div class="mb-3">
                <i class="bi bi-bag" style="font-size: 3rem; color: #667eea;"></i>
            </div>
            <h5>Publiez vos objets</h5>
            <p class="text-muted">Créez une annonce pour chaque objet que vous souhaitez échanger</p>
        </div>
        <div class="col-md-4 text-center">
            <div class="mb-3">
                <i class="bi bi-search" style="font-size: 3rem; color: #667eea;"></i>
            </div>
            <h5>Découvrez des objets</h5>
            <p class="text-muted">Parcourez les objets disponibles et trouvez ce que vous cherchez</p>
        </div>
        <div class="col-md-4 text-center">
            <div class="mb-3">
                <i class="bi bi-arrow-left-right" style="font-size: 3rem; color: #667eea;"></i>
            </div>
            <h5>Échangez facilement</h5>
            <p class="text-muted">Proposez des échanges et acceptez les propositions des autres</p>
        </div>
    </div>

    <h3 class="mb-4 text-center">Objets récemment ajoutés</h3>

    <?php if (empty($recent_objects)): ?>
        <div class="alert alert-info text-center">
            Aucun objet disponible pour le moment.
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($recent_objects as $object): ?>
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

                            <small class="text-muted">
                                <i class="bi bi-person"></i> <?= htmlspecialchars($object['username']) ?>
                            </small>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-5">
            <a href="/login" class="btn btn-primary btn-lg">
                <i class="bi bi-search"></i> Voir tous les objets
            </a>
        </div>
    <?php endif; ?>
</div>
