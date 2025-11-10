<?php
class Router {
    private $routes = [];

    public function get($path, $view) {
        $this->routes[$path] = $view;
    }

    public function dispatch($uri) {
        $path = parse_url($uri, PHP_URL_PATH);
        $view = $this->routes[$path] ?? null;

        include_once __DIR__ . '/../includes/header.php';

        if ($view && file_exists(__DIR__ . '/../views/' . $view . '.php')) {
            include __DIR__ . '/../views/' . $view . '.php';
        } else {
            http_response_code(404);
            echo "<h2 style='text-align:center;margin-top:50px;'>404 - الصفحة غير موجودة</h2>";
        }

        include_once __DIR__ . '/../includes/footer.php';
    }
}
