<?php

class Posts {
    
public function __construct( private ?int $id = null, private string $title, private string $excerpt, private string $content, private string $author, private DateTime $created_at, private Categories $category)
{
    
}

public function getId() : int {
    return $this->id;
}
public function setId(?int $id) : void {
    $this->id = $id;
}

public function getTitle() : string {
    return $this->title;
}
public function setTitle(string $title) : void {
    $this->title = $title;
}

public function getExcerpt() : string {
    return $this->excerpt;
}
public function setExcerpt(string $excerpt) : void {
    $this->excerpt = $excerpt;
}

public function getContent() : string {
    return $this->content;
}
public function setContent(string $content) : void {
    $this->content = $content;
}

public function getAuthor() : string {
    return $this->author;
}
public function setAuthor(string $author) : void {
    $this->author = $author;
}

public function getCreated_at() : DateTime {
    return $this->created_at;
}
public function setCreated_at(DateTime $created_at) : void{
    $this->created_at = $created_at;
}

public function getCategory() : Categories {
    return $this->category;
}
public function setCategory(Categories $category) : void {
    $this->category = $category;
}
}
?>