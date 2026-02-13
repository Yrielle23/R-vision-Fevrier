<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body p-5">
                <h2 class="card-title mb-4">
                    <i class="bi bi-box-arrow-in-right"></i> Connexion
                </h2>

                <form method="POST" action="/login">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="alice@example.com" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Mot de passe</label>
                        <input type="password" class="form-control" id="password" name="password"
                               value="password123" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mb-3">
                        <i class="bi bi-check-lg"></i> Se connecter
                    </button>
                </form>

                <hr>

                <p class="text-center mb-0">
                    Pas encore inscrit? 
                    <a href="/register" class="text-decoration-none">S'inscrire</a>
                </p>
            </div>
        </div>
    </div>
</div>
