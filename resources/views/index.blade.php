<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des services</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="/">Service Booking</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('services.index') }}">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('bookings.index') }}">Réservations</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Liste des services</h1>
            <a href="{{ route('services.create') }}" class="btn btn-primary">Créer un service</a>
        </div>

        @if($services->count() > 0)
            <div class="row">
                @foreach($services as $service)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            @if($service->image)
                                <img src="{{ asset('storage/' . $service->image) }}" 
                                     class="card-img-top" 
                                     alt="{{ $service->title }}"
                                     style="height: 200px; object-fit: cover;">
                            @else
                                <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" 
                                     style="height: 200px;">
                                    <span class="text-white">Pas d'image</span>
                                </div>
                            @endif
                            
                            <div class="card-body">
                                <h5 class="card-title">{{ $service->title }}</h5>
                                <p class="card-text">{{ Str::limit($service->description, 100) }}</p>
                                <p class="mb-1"><strong>Durée:</strong> {{ $service->duration }} min</p>
                                <p class="mb-3"><strong>Prix:</strong> {{ number_format($service->price, 2) }} DH</p>
                                
                                <div class="d-flex gap-2">
                                    <a href="{{ route('services.show', $service) }}" class="btn btn-sm btn-info">Voir</a>
                                    <a href="{{ route('services.edit', $service) }}" class="btn btn-sm btn-warning">Modifier</a>
                                    <form action="{{ route('services.destroy', $service) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                onclick="return confirm('Êtes-vous sûr ?')">
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-center">
                {{ $services->links() }}
            </div>
        @else
            <div class="alert alert-info">
                Aucun service disponible. <a href="{{ route('services.create') }}">Créer le premier service</a>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>