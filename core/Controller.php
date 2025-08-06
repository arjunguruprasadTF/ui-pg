<?php
namespace Core;

use App\Models\BreadcrumbModel;

abstract class Controller {
    protected $layout = 'default';
    protected $breadcrumb;

    public function __construct() {
        require_once __DIR__ . '/../app/models/BreadcrumbModel.php';
        $this->breadcrumb = new BreadcrumbModel();
    }

    protected function view($viewName, $data = [], $layout = null) {
        // Add breadcrumbs to view data
        $data['breadcrumbs'] = $this->renderBreadcrumbs();
        
        // Extract data to be used in view
        extract($data);
        
        // Determine layout
        $layoutToUse = $layout ?? $this->layout;
        
        // Prepare view content
        $viewPath = '../app/views/' . $viewName . '.php';
        
        if (!file_exists($viewPath)) {
            die("View does not exist: $viewPath");
        }
        
        // Start output buffering for view content
        ob_start();
        require_once $viewPath;
        $content = ob_get_clean();
        
        // Render layout with view content
        $layoutPath = '../app/views/layouts/' . $layoutToUse . '.php';
        
        if (!file_exists($layoutPath)) {
            die("Layout does not exist: $layoutPath");
        }
        
        // Pass content and original data to layout
        $pageTitle = $data['title'] ?? 'My Application';
        require_once $layoutPath;
    }

    protected function model($modelName) {
        $modelPath = '../app/models/' . ucfirst($modelName) . 'Model.php';
        
        if (file_exists($modelPath)) {
            require_once $modelPath;
            $modelNamespace = 'App\\Models\\' . ucfirst($modelName) . 'Model';
            return new $modelNamespace();
        }
        
        return null;
    }

    protected function setBreadcrumbs($items) {
        $this->breadcrumb->clear();
        foreach ($items as $item) {
            $this->breadcrumb->add($item['text'], $item['link'] ?? null);
        }
    }

    protected function renderBreadcrumbs() {
        $items = $this->breadcrumb->getItems();
        $html = '<div class="breadcrumbs">';
        foreach ($items as $index => $item) {
            if ($index > 0) {
                $html .= '<span class="breadcrumb-separator">/</span>';
            }
            if (isset($item['link'])) {
                $html .= '<a href="' . $item['link'] . '" class="breadcrumb-link">' . htmlspecialchars($item['text']) . '</a>';
            } else {
                $html .= '<span class="breadcrumb-current">' . htmlspecialchars($item['text']) . '</span>';
            }
        }
        $html .= '</div>';
        return $html;
    }
}