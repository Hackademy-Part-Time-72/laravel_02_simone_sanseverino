<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Homepage</title>
    <!-- CDN Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- CDN Bootstrap -->
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar bg-dark border-bottom border-body" data-bs-theme="dark">  <div class="container-fluid">
    <a class="navbar-brand text-warning" href="#">Aulab</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" href="/">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('services') }}">Servizi</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('about-us') }}">Chi siamo</a>
        </li>
      </ul>
      
    </div>
  </div>
</nav>


<section class="py-5 bg-light">
    <div class="container px-5 my-5">
        <div class="row gx-5 justify-content-center">
            <div class="col-lg-8 text-center">
                <h2 class="fw-bolder text-warning mb-3">Benvenuti in Aulab</h2>
                <p class="lead fw-normal text-muted mb-5">Soluzioni su misura per far crescere il tuo business.</p>
            </div>
        </div>

        <div class="row gx-5">
            <div class="col-lg-4 mb-5">
                <div class="card h-100 shadow border-0">
                    <div class="card-body p-4 text-center">
                        <i class="bi bi-collection text-warning display-1"></i>
                        <h5 class="fw-bolder mt-3">Ampio Catalogo</h5>
                        <p class="card-text text-muted">Offriamo una vasta gamma di servizi per ogni tua esigenza.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-5">
                <div class="card h-100 shadow border-0">
                    <div class="card-body p-4 text-center">
                        <i class="bi bi-building text-warning display-1"></i>
                        <h5 class="fw-bolder mt-3">Esperienza</h5>
                        <p class="card-text text-muted">Anni di lavoro sul campo per garantirti il miglior risultato.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-5">
                <div class="card h-100 shadow border-0">
                    <div class="card-body p-4 text-center">
                        <i class="bi bi-toggles2 text-warning display-1"></i>
                        <h5 class="fw-bolder mt-3">Personalizzazione</h5>
                        <p class="card-text text-muted">Ogni progetto è unico, esattamente come la tua visione.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>