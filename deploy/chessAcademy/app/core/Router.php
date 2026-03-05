<?php
/**
 * Front-Controller Router
 */
class Router
{
    private array $routes = [];

    public function __construct()
    {
        $this->registerRoutes();
    }

    private function registerRoutes(): void
    {
        $this->routes = [
            ''                              => ['AuthController',       'login'],
            'auth/login'                    => ['AuthController',       'login'],
            'auth/register'                 => ['AuthController',       'register'],
            'auth/logout'                   => ['AuthController',       'logout'],
            'auth/forgot-password'          => ['AuthController',       'forgotPassword'],
            'auth/reset-password'           => ['AuthController',       'resetPassword'],

            'admin/dashboard'               => ['AdminController',      'dashboard'],
            'admin/drilldown'               => ['AdminController',      'drilldown'],
            'admin/users'                   => ['AdminController',      'users'],

            'admin/tournaments'             => ['TournamentController', 'adminIndex'],
            'admin/tournaments/create'      => ['TournamentController', 'create'],
            'admin/tournaments/store'       => ['TournamentController', 'store'],
            'admin/tournaments/edit'        => ['TournamentController', 'edit'],
            'admin/tournaments/update'      => ['TournamentController', 'update'],
            'admin/tournaments/delete'      => ['TournamentController', 'delete'],
            'admin/tournaments/toggle'      => ['TournamentController', 'toggle'],
            'admin/tournaments/participants'=> ['TournamentController', 'participants'],
            'admin/tournaments/export'      => ['TournamentController', 'exportCsv'],

            'admin/payments'                => ['PaymentController',    'adminIndex'],
            'admin/payments/approve'        => ['PaymentController',    'approve'],
            'admin/payments/reject'         => ['PaymentController',    'reject'],

            'admin/discounts'               => ['DiscountController',   'adminIndex'],
            'admin/discounts/create'        => ['DiscountController',   'create'],
            'admin/discounts/store'         => ['DiscountController',   'store'],
            'admin/discounts/toggle'        => ['DiscountController',   'toggle'],

            'user/dashboard'                => ['UserController',       'dashboard'],
            'user/profile'                  => ['UserController',       'profile'],
            'user/profile/update'           => ['UserController',       'updateProfile'],
            'user/tournaments'              => ['UserController',       'tournaments'],
            'user/tournaments/register'     => ['UserController',       'registerTournament'],
            'user/tournaments/my'           => ['UserController',       'myTournaments'],
            'user/payment/upload'           => ['PaymentController',    'upload'],
            'user/payment/receipt'          => ['PaymentController',    'receipt'],

            'api/validate-discount'         => ['DiscountController',   'validateDiscount'],
        ];
    }

    public function dispatch(string $url): void
    {
        $segments = array_values(array_filter(explode('/', trim($url, '/'))));
        $param    = null;

        // Try exact match first, then strip trailing segment as param
        $key = implode('/', $segments);

        if (!isset($this->routes[$key]) && count($segments) > 0) {
            $param      = array_pop($segments);
            $key        = implode('/', $segments);
        }

        if (!isset($this->routes[$key])) {
            // Default route
            $this->load('AuthController', 'login', null);
            return;
        }

        [$controller, $action] = $this->routes[$key];
        $this->load($controller, $action, $param);
    }

    private function load(string $controller, string $action, ?string $param): void
    {
        $controllerFile = APP_ROOT . '/app/controllers/' . $controller . '.php';

        if (!file_exists($controllerFile)) {
            http_response_code(404);
            echo '<h1>404 - Controller not found</h1>';
            return;
        }

        require_once $controllerFile;
        $instance = new $controller();

        if (!method_exists($instance, $action)) {
            http_response_code(404);
            echo '<h1>404 - Action not found</h1>';
            return;
        }

        $param !== null ? $instance->$action($param) : $instance->$action();
    }
}
