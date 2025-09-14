<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Simulateur d'épargne</title>
</head>
<body>
<div class="container mt-5">
    <h2>Simulateur d'épargne</h2>
    <form action="{{ route('calculEpargne') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="montant_objectif" class="form-label">Montant Objectif</label>
            <input type="number" class="form-control" id="montant_objectif" name="montant_objectif" required>
        </div>
        <div class="mb-3">
            <label for="capital_initial" class="form-label">Capital Initial</label>
            <input type="number" class="form-control" id="capital_initial" name="capital_initial" required>
        </div>
        <button type="submit" class="btn btn-primary">Calculer</button>
    </form>
</div>
</body>
</html>