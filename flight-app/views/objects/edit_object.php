<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body p-5">
                <h2 class="card-title mb-4">
                    <i class="bi bi-pencil"></i> Modifier l'objet
                </h2>

                <form method="POST" action="/update-object/<?= $object['id'] ?>" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="title" class="form-label">Titre de l'objet *</label>
                        <input type="text" class="form-control" id="title" name="title" 
                               value="<?= htmlspecialchars($object['title']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4"><?= htmlspecialchars($object['description']) ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="category_id" class="form-label">Catégorie *</label>
                                <select class="form-select" id="category_id" name="category_id" required>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>" 
                                            <?= $cat['id'] == $object['category_id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($cat['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="estimated_price" class="form-label">Prix estimatif (€)</label>
                                <input type="number" class="form-control" id="estimated_price" name="estimated_price" 
                                       value="<?= $object['estimated_price'] ?>" step="0.01" min="0">
                            </div>
                        </div>
                    </div>

                    <?php if (!empty($object['photos'])): ?>
                        <div class="mb-3">
                            <label class="form-label">Photos actuelles</label>
                            <div class="row">
                                <?php foreach ($object['photos'] as $photo): ?>
                                    <div class="col-md-3 mb-2">
                                        <img src="<?= htmlspecialchars($photo) ?>" class="img-fluid rounded" alt="Photo">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label for="photos" class="form-label">Ajouter des photos</label>
                        <input type="file" class="form-control" id="photos" name="photos[]" 
                               multiple accept="image/*">
                        <small class="text-muted">Vous pouvez sélectionner plusieurs photos</small>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="bi bi-check-lg"></i> Mettre à jour
                        </button>
                        <a href="/my-objects" class="btn btn-secondary">
                            <i class="bi bi-x-lg"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
