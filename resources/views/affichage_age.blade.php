<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Résultat d'épargne</title>
</head>
<body>
<div class="container mt-5">
    <h2>Résultat d'épargne</h2>
    <ul class="list-group">
        <li class="list-group-item">Montant à économiser chaque mois pour 1 an : {{ $resultats['1an'] }} dhs</li>
        <li class="list-group-item">Montant à économiser chaque mois pour 2 ans : {{ $resultats['2ans'] }} dhs</li>
        <li class="list-group-item">Montant à économiser chaque mois pour 3 ans : {{ $resultats['3ans'] }} dhs</li>
    </ul>
    <a href="{{ route('index') }}" class="btn btn-primary mt-3">Recommencer</a>
</div>
</body>
</html>