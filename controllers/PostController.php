<?php

class PostController extends AbstractController {
 
 public function __construct()
    {
    
    }

public function showPost() : void {
    $manager = new PostManager();
    $posts = $manager->findAll();
     $this->render("show-post.phtml", ["posts" => $posts]);
}
}
?>