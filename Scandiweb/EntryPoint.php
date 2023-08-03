<?php

namespace Scandiweb;

class EntryPoint
{
    public function __construct(private \Scandiweb\Website $website)
    {
    }

    public function run($uri, $method)
    {
        try {
            $this->checkUri($uri);

            if (empty($uri)) {
                $uri = $this->website->getDefaultRoute();
            }

            $route = explode('/', $uri);
            $controllerName = array_shift($route);
            $action = array_shift($route);

            if ($method == 'POST') {
                $action .= 'Submit';
            }

            $controller = $this->website->getController($controllerName);

            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                $this->handleXHR($controller, $action, $route);
            }

            if (is_callable([$controller, $action])) {
                $page = $controller->$action(...$route);
                $title = $page['title'];
                $output = $this->loadTemplate($page['template'], $page['variables'] ?? []);
            } else {
                http_response_code(404);
                $title = 'Not Found';
                $output = 'Sorry, the page you are looking for could not be found';
            }
        } catch (\PDOException $e) {
            $title = 'An error has occured';
            $output = 'Database error: ' . $e->getMessage() .
                ' in ' . $e->getFile() . ':' . $e->getLine();
        }

        $layoutVariables = $this->website->getLayoutVariables();
        $layoutVariables['title'] = $title;
        $layoutVariables['output'] = $output;
        echo $this->loadTemplate('layout.html.php', $layoutVariables);
    }

    private function checkUri($uri)
    {
        if ($uri != strtolower($uri)) {
            http_response_code(301);
            header('location /' . strtolower($uri));
        }
    }

    private function loadTemplate($templateFileName, $variables = [])
    {
        extract($variables);

        ob_start();
        include __DIR__ . '/../templates/' . $templateFileName;

        return ob_get_clean();
    }

    private function handleXHR($controller, $action, $route)
    {
        if (!is_callable([$controller, $action])) {
            http_response_code(400);
            exit;
        }
        $output = $controller->$action(...$route);
        if ($_SERVER["CONTENT_TYPE"] == 'text/html') {
            echo $this->loadTemplate($output);
        }
        exit;
    }
}
