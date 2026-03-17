<?php

class CategoriesManager extends AbstractManager {
    
public function findAll() {
    $query = $this->db->prepare('SELECT * FROM categories');
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_ASSOC);
    $categories = [];

    foreach($results as $result) {
        $categorie = new Categories(null , $result['title_' . $_SESSION['lang']], $result['description_' . $_SESSION['lang']]);
        $categorie->setId($result['id']);
        $categories[] = $categorie; 
    }
    return $categories;
}
}