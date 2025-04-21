<!DOCTYPE html>
<html lang="fr">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Yalink | Gestion des arrière-plans</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/background-styles.css') }}">
    <style>
        .background-preview {
            width: 100%;
            height: 150px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid #dee2e6;
        }
        
        .active-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: #198754;
            color: white;
            padding: 5px 10px;
            border-radius: 30px;
            font-size: 12px;
        }
        
        .card {
            transition: transform 0.3s;
            position: relative;
        }
        
        .card:hover {
            transform: translateY(-5px);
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
                <h1>Gestion des images d'arrière-plan</h1>
                <a href="{{ route('portfolio') }}" class="btn btn-secondary mb-4">Retour au portfolio</a>
            </div>
            
            @if(session('success'))
                <div class="col-12">
                    <div class="alert alert-success">{{ session('success') }}</div>
                </div>
            @endif
            
            @if(session('error'))
                <div class="col-12">
                    <div class="alert alert-danger">{{ session('error') }}</div>
                </div>
            @endif
            
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Ajouter un nouvel arrière-plan</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.backgrounds.upload') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="background" class="form-label">Choisir une image</label>
                                <input type="file" class="form-control" id="background" name="background" accept="image/*" required>
                                <small class="text-muted">Format recommandé: 1920x1080px, max: 2Mo</small>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Télécharger</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-8 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Images d'arrière-plan disponibles</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @if(count($backgroundsList) > 0)
                                @foreach($backgroundsList as $background)
                                    <div class="col-md-6 mb-4">
                                        <div class="card">
                                            @if($background['name'] === 'bg-pattern.jpg')
                                                <span class="active-badge">Active</span>
                                            @endif
                                            <img src="{{ asset($background['path']) }}" alt="{{ $background['name'] }}" class="background-preview">
                                            <div class="card-body">
                                                <h6>{{ $background['name'] }}</h6>
                                                <p class="text-muted small">
                                                    {{ $background['size'] }} KB<br>
                                                    Modifié le: {{ $background['last_modified'] }}
                                                </p>
                                                <div class="d-flex">
                                                    @if($background['name'] !== 'bg-pattern.jpg')
                                                        <form action="{{ route('admin.backgrounds.set-active') }}" method="POST" class="me-2">
                                                            @csrf
                                                            <input type="hidden" name="background" value="{{ $background['name'] }}">
                                                            <button type="submit" class="btn btn-sm btn-primary">Définir comme actif</button>
                                                        </form>
                                                        
                                                        <form action="{{ route('admin.backgrounds.delete') }}" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <input type="hidden" name="background" value="{{ $background['name'] }}">
                                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette image?')">Supprimer</button>
                                                        </form>
                                                    @else
                                                        <span class="badge bg-success">Image active</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="col-12">
                                    <div class="alert alert-info">
                                        Aucune image d'arrière-plan n'a été téléchargée. Commencez par en ajouter une !
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>