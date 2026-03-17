<?php

class CategoriesController extends AbstractController {
    
 public function __construct()
    {
    }


public function showCategories() : void {
    $this->render('show-categories.phtml', []);
}
}
?>