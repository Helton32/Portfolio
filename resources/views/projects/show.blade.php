<!DOCTYPE html>
<html lang="fr">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Yalink | {{ $project->title }}</title>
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
        .project-image {
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            height: auto;
            max-height: 500px;
            object-fit: cover;
        }
        
        .tech-badge {
            background-color: #f0f0f0;
            color: #333;
            padding: 8px 15px;
            border-radius: 30px;
            margin: 0 5px 10px 0;
            display: inline-block;
            font-size: 14px;
        }
        
        .project-info {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .info-label {
            font-weight: bold;
            margin-bottom: 5px;
            color: #6c757d;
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
        <div class="row mb-4">
            <div class="col-12">
                <a href="{{ route('portfolio') }}" class="btn btn-secondary">
                    <i class="ri-arrow-left-line"></i> Retour aux projets
                </a>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-8">
                <h1 class="mb-4">{{ $project->title }}</h1>
                
                <div class="mb-4">
                    <img src="{{ $project->image_url }}" alt="{{ $project->title }}" class="project-image">
                </div>
                
                <div class="mb-4">
                    <h3>À propos de ce projet</h3>
                    <p class="lead">{{ $project->description }}</p>
                </div>
                
                @if($project->technologies)
                    <div class="mb-4">
                        <h3>Technologies utilisées</h3>
                        <div class="mt-3">
                            @foreach($project->getTechnologiesArrayAttribute() as $tech)
                                <span class="tech-badge">{{ $tech }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
            
            <div class="col-lg-4">
                <div class="project-info">
                    <h3 class="mb-4">Détails du projet</h3>
                    
                    <div class="mb-3">
                        <p class="info-label">Catégorie</p>
                        <p>
                            @if($project->category == 'mobile')
                                Application Mobile
                            @elseif($project->category == 'web')
                                Site Web
                            @elseif($project->category == 'ecommerce')
                                E-commerce
                            @else
                                {{ ucfirst($project->category) }}
                            @endif
                        </p>
                    </div>
                    
                    @if($project->completion_date)
                        <div class="mb-3">
                            <p class="info-label">Date de réalisation</p>
                            <p>{{ $project->completion_date->format('d/m/Y') }}</p>
                        </div>
                    @endif
                    
                    @if($project->url)
                        <div class="mb-3">
                            <p class="info-label">Lien du projet</p>
                            <p><a href="{{ $project->url }}" target="_blank" class="btn btn-sm btn-primary">
                                <i class="ri-external-link-line"></i> Visiter le site
                            </a></p>
                        </div>
                    @endif
                    
                    @auth
                        <div class="mt-4">
                            <h4>Actions administrateur</h4>
                            <div class="d-grid gap-2">
                                <a href="{{ route('projects.edit', $project) }}" class="btn btn-warning">
                                    <i class="ri-edit-line"></i> Modifier le projet
                                </a>
                                <form action="{{ route('projects.destroy', $project) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce projet?')">
                                        <i class="ri-delete-bin-line"></i> Supprimer le projet
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>