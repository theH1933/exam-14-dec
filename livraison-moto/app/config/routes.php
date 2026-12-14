<?php
use App\Controllers\AccueilController;
use App\Controllers\TourneeController;

Flight::route('GET /', [AccueilController::class, 'index']);

// Tournées
Flight::route('GET /tournees',      [TourneeController::class, 'index']);
Flight::route('GET /tournees/add',  [TourneeController::class, 'showAdd']);
Flight::route('POST /tournees/add', [TourneeController::class, 'add']);
