<?php

class AccueilController
{
    public function index()
    {
        Flight::render('accueil');
    }
}