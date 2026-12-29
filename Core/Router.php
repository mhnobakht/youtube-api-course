<?php


class Router
{

    private $routes = [];

    public function get($url, $action)
    {
        return $this->AddRouter($url, 'GET', $action);
    }
    public function post($url, $action)
    {
        return $this->AddRouter($url, 'POST', $action);
    }
    public function put($url, $action)
    {
        return $this->AddRouter($url, 'PUT', $action);
    }
    public function delete($url, $action)
    {
        return $this->AddRouter($url, 'DELETE', $action);
    }


    public function AddRouter($url, $method, $action)
    {

        $Pattern = preg_replace('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', '(?P<$1>[^/]+)', $url);
        $PatternURL = '#^' . $Pattern . '$#';

        $this->routes[] = [
            'Pattern' => $PatternURL,
            'Method' => $method,
            'Action' => $action,
        ];

    }

    public function Run()
    {

        $Url = parse_url(htmlspecialchars($_SERVER['REQUEST_URI']), PHP_URL_PATH);
        $Method = htmlspecialchars($_SERVER['REQUEST_METHOD']);
        foreach ($this->routes as $route) {

            $RouteAction = $route['Action'];
            $RouteMethod = $route['Method'];
            $RoutePattern = $route['Pattern'];


            if ($RouteMethod !== $Method) {
                continue;
            }

            if (!preg_match($RoutePattern, $Url, $matches)) {
                continue;
            }

            unset($matches[0]);

            if ($RouteAction instanceof \Closure) {
                $RouteAction(...array_values($matches));
                return;
            }



            if (is_array($RouteAction)) {
                [$Class, $MethodName] = $RouteAction;
                $controller = new $Class;
                return $controller->$MethodName(...array_values($matches));
            }


        }
        http_response_code(404);
        $response = json_encode([
            'error' => 'Invalid Route, 404 not found.',
            'error_code' => '404',
            'requested_route' => $route
        ]);
        echo $response;
    }

}
