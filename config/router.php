<?php 

class Router {

public function __construct()
{
    
}
    public function handleRequest(): void
    {
        if (isset($_GET["route"])) {
            if ($_GET["route"] === "show-posts") {
                $controller = new PostController();
                $controller->showPost();
            } elseif ($_GET['route'] === "show-categories") {
                $controller = new CategoriesController();
                $controller->showCategories();
	} } 
    else {
            $controller = new CategoriesController();
            $controller->showCategories();
        }
    }
}

    