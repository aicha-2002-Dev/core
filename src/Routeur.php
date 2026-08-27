<?php
class Routeur
{
    private array $routes = [];

    public function __construct()
    {
        $this->routes = [
            '/' => [
                'controller' => 'EleveController',
                'action' => 'view'
            ],
            '/eleves/bientot' => [
        'controller' => 'EleveController',
        'action' => 'bientot'
    ],
    '/inscription/eleve' => [
        'controller' => 'InscriptionController',
        'action' => 'etapeEleve',
        'action_post' => 'enregistrerEleve'
    ],
    '/inscription/responsable' => [
        'controller' => 'InscriptionController',
        'action' => 'etapeResponsable',
        'action_post' => 'enregistrerResponsable'
    ],
     '/inscription/justificatifs' => [
        'controller' => 'InscriptionController',
        'action' => 'etapeJustificatifs',
        'action_post' => 'enregistrerJustificatifs'
    ],
    '/inscription/validation' => [
        'controller' => 'InscriptionController',
        'action' => 'etapeValidation',
        'action_post' => 'creerDossier'
    ]

        ];
    }

    public function distribuer(): void
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        if (!isset($this->routes[$uri])) {
            http_response_code(404);
            echo "Page introuvable";
            exit;
        }

        $controllerClass = $this->routes[$uri]['controller'];
        $methode = $_SERVER['REQUEST_METHOD'];
        $action = ($methode === 'POST' && isset($this->routes[$uri]['action_post']))
           ? $this->routes[$uri]['action_post']
           : $this->routes[$uri]['action'];

        if (class_exists($controllerClass)) {

            $controllerInstance = new $controllerClass();

            if (method_exists($controllerInstance, $action)) {
                $controllerInstance->$action();
            } else {
                http_response_code(500);
                echo "Erreur : La méthode '$action' est introuvable.";
            }
        } else {
            http_response_code(404);
            echo "Erreur : Le contrôleur '$controllerClass' est introuvable.";
        }
    }
}
