<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $service->title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="/">Service Booking</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('services.index') }}">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('bookings.index') }}">Réservations</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">{{ $service->title }}</h4>
                        <a href="{{ route('services.index') }}" class="btn btn-sm btn-secondary">Retour</a>
                    </div>
                    <div class="card-body">
                        @if($service->image)
                            <div class="mb-4 text-center">
                                <img src="{{ asset('storage/' . $service->image) }}" 
                                     alt="{{ $service->title }}" 
                                     class="img-fluid rounded" 
                                     style="max-height: 400px;">
                            </div>
                        @endif

                        <div class="mb-3">
                            <h5>Description</h5>
                            <p>{{ $service->description }}</p>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h6>Durée</h6>
                                <p>{{ $service->duration }} minutes</p>
                            </div>
                            <div class="col-md-6">
                                <h6>Prix</h6>
                                <p class="fs-4 text-primary fw-bold">{{ number_format($service->price, 2) }} DH</p>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('services.edit', $service) }}" class="btn btn-warning">Modifier</a>
                            <form action="{{ route('services.destroy', $service) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" 
                                        onclick="return confirm('Êtes-vous sûr ?')">
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>