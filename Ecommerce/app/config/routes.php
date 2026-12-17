
<?php

use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

// Charger les modèles
require_once __DIR__ . '/../models/CategorieModel.php';
require_once __DIR__ . '/../models/ProduitsModel.php';

// Charger les contrôleurs
require_once __DIR__ . '/../controllers/HomeController.php';
require_once __DIR__ . '/../controllers/ProduitsController.php';

/** @var Router $router */
/** @var Engine $app */

$router->group('', function (Router $router) use ($app) {

    // Page d'accueil
    $router->get('/', function () use ($app) {
        $db = $app->db();

        $categorieModel = new CategorieModel($db);
        $produitsModel = new ProduitsModel($db);

        $controller = new HomeController(
            $categorieModel,
            $produitsModel
        );

        $controller->index();
    });

    // Tous les produits
    $router->get('/produits', function () use ($app) {
        $db = $app->db();

        $categorieModel = new CategorieModel($db);
        $produitsModel = new ProduitsModel($db);

        $controller = new ProduitsController(
            $categorieModel,
            $produitsModel
        );

        $controller->index();
    });

    // Produits d'une catégorie
    $router->get('/categorie/@id', function ($id) use ($app) {
        $db = $app->db();

        $categorieModel = new CategorieModel($db);
        $produitsModel = new ProduitsModel($db);

        $controller = new ProduitsController(
            $categorieModel,
            $produitsModel
        );

        $controller->parCategorie($id);
    });

    // Fiche d'un produit
    $router->get('/produit/@id', function ($id) use ($app) {
        $db = $app->db();

        $categorieModel = new CategorieModel($db);
        $produitsModel = new ProduitsModel($db);

        $controller = new ProduitsController(
            $categorieModel,
            $produitsModel
        );

        $controller->fiche($id);
    });

}, [SecurityHeadersMiddleware::class]);
