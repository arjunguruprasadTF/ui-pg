<?php
namespace App\Models;

use Core\Model;
class BreadcrumbModel extends Model {
    private $items = [];

    public function add($text, $link = null) {
        $this->items[] = [
            'text' => $text,
            'link' => $link
        ];
        return $this;
    }

    public function getItems() {
        return $this->items;
    }

    public function clear() {
        $this->items = [];
        return $this;
    }
} 