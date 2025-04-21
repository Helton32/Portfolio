<!DOCTYPE html>
<html lang="fr">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Yalink | Modifier un Projet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url("{{ asset('images/backgrounds/bg-pattern.jpg') }}");
            background-attachment: fixed;
            background-size: cover;
            background-position: center;
            position: relative;
        }
        
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.92);
            z-index: -1;
        }
        
        .card {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <nav>
        <div class="nav__content">
        <div class="logo"><a href="#">Yalink</a></div>
        <label for="check" class="checkbox">
            <i class="ri-menu-line"></i>
        </label>
        <input type="checkbox" name="check" id="check">    
        <ul>
            <li><a href="/">Accueil</a></li>
            <li><a href="/about">À propos</a></li>
            <li><a href="/services">Nos services</a></li>
            <li><a href="/portfolio">Réalisations</a></li>
            <li><a href="/contact">Contact</a></li>
        </ul>
        </div>
    </nav>

    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-12 mb-4">
                <h1>Modifier le projet</h1>
                <a href="{{ route('portfolio') }}" class="btn btn-secondary mb-4">Retour aux projets</a>
            </div>
            
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        
                        <form action="{{ route('projects.update', $project) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            
                            <div class="mb-3">
                                <label for="title" class="form-label">Titre du projet</label>
                                <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $project->title) }}" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="5" required>{{ old('description', $project->description) }}</textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="category" class="form-label">Catégorie</label>
                                <select class="form-select" id="category" name="category">
                                    <option value="mobile" {{ old('category', $project->category) == 'mobile' ? 'selected' : '' }}>Application Mobile</option>
                                    <option value="web" {{ old('category', $project->category) == 'web' ? 'selected' : '' }}>Site Web</option>
                                    <option value="ecommerce" {{ old('category', $project->category) == 'ecommerce' ? 'selected' : '' }}>E-commerce</option>
                                    <option value="other" {{ old('category', $project->category) == 'other' ? 'selected' : '' }}>Autre</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="image" class="form-label">Image du projet</label>
                                @if($project->image_path)
                                    <div class="mb-2">
                                        <img src="{{ $project->image_url }}" alt="{{ $project->title }}" style="max-width: 200px; max-height: 150px; object-fit: cover;" class="img-thumbnail">
                                    </div>
                                @endif
                                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                <small class="text-muted">Laissez vide pour conserver l'image actuelle. Format recommandé: 16:9, taille max: 2Mo</small>
                            </div>
                            
                            <div class="mb-3">
                                <label for="url" class="form-label">URL du projet (facultatif)</label>
                                <input type="url" class="form-control" id="url" name="url" value="{{ old('url', $project->url) }}">
                            </div>
                            
                            <div class="mb-3">
                                <label for="completion_date" class="form-label">Date de réalisation (facultatif)</label>
                                <input type="date" class="form-control" id="completion_date" name="completion_date" value="{{ old('completion_date', $project->completion_date ? $project->completion_date->format('Y-m-d') : '') }}">
                            </div>
                            
                            <div class="mb-3">
                                <label for="technologies" class="form-label">Technologies utilisées (séparées par des virgules)</label>
                                <input type="text" class="form-control" id="technologies" name="technologies" value="{{ old('technologies', $project->technologies) }}" placeholder="Laravel, React, MySQL, etc.">
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Mettre à jour le projet</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>