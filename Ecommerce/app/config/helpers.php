<?php

/*
 * Fonction d'affichage des pages
 */
function page($vue, $donnees = [])
{
    $categories = $donnees['categories'] ?? [];

    // Préparer le header
    Flight::render('header', ['categories' => $categories], 'header');

    // Préparer le footer
    Flight::render('footer', ['categories' => $categories], 'footer');

    // Préparer le contenu de la page
    Flight::render($vue, $donnees, 'contenu');

    // Afficher le layout complet
    Flight::render('layout', [
        'titre' => $donnees['titre'] ?? 'Hexashop'
    ]);
}