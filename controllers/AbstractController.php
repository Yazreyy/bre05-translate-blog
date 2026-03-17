<?php

abstract class AbstractController
{
    
    public function __construct()
    {

    }
    protected function render(string $route, array $data) : void {
        extract($data);
        require "./templates/$route";
    }

    protected function redirect(string $route) {
        header("Location: $route");
    }
}

?>