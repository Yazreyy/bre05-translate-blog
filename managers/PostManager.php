<?php
class PostManager extends AbstractManager {
    public function findAll() {
        $query = $this->db->prepare('SELECT posts.* , categories.title_fr, categories.title_en,
        categories.description_fr, categories.description_en
        FROM posts
        JOIN categories ON posts.category_id = category_id');
        $query->execute();
        $results = $query->fetchAll(PDO::FETCH_ASSOC);
        

        foreach($results as $result) {
            $category = new Categories(null, $result['title_' . $_SESSION['lang']], $result['description_' . $_SESSION['lang']]);
            $post = new Posts(null , $result['title_' . $_SESSION['lang']], $result['excerpt_' . $_SESSION['lang']], $result['content_' . $_SESSION['lang']],
            $result['author'], new DateTime($result['created_at']), $category);
            $post->setId($result['id']);
            $posts[] = $post;
        }

        return $posts;
    }
}