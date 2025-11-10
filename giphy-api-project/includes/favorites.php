<?php
class Favorites {
    private $storageFile = 'favorites.json';
    private $searchFile = 'search_history.json';
    private $dataDir = __DIR__ . '/../data/';

    public function __construct() {
        if (!is_dir($this->dataDir)) {
            mkdir($this->dataDir, 0755, true);
        }
    }

    private function getFilePath($file) {
        return $this->dataDir . $file;
    }

    private function loadFavorites() {
        $file = $this->getFilePath($this->storageFile);
        if (!file_exists($file)) {
            return [];
        }
        
        $json = file_get_contents($file);
        $data = json_decode($json, true);
        return is_array($data) ? $data : [];
    }

    private function saveFavorites($favorites) {
        $file = $this->getFilePath($this->storageFile);
        $json = json_encode($favorites, JSON_PRETTY_PRINT);
        return file_put_contents($file, $json) !== false;
    }

    private function loadSearchHistory() {
        $file = $this->getFilePath($this->searchFile);
        if (!file_exists($file)) {
            return [];
        }
        
        $json = file_get_contents($file);
        $data = json_decode($json, true);
        return is_array($data) ? $data : [];
    }

    private function saveSearchHistory($history) {
        $file = $this->getFilePath($this->searchFile);
        $json = json_encode($history, JSON_PRETTY_PRINT);
        return file_put_contents($file, $json) !== false;
    }

    public function addFavorite($userId, $gifData) {
        $favorites = $this->loadFavorites();
        
        if (!isset($favorites[$userId])) {
            $favorites[$userId] = [];
        }

        // Check if already favorited
        foreach ($favorites[$userId] as $fav) {
            if ($fav['id'] === $gifData['id']) {
                return false; // Already exists
            }
        }

        $favorites[$userId][] = $gifData;
        return $this->saveFavorites($favorites);
    }

    public function removeFavorite($userId, $gifId) {
        $favorites = $this->loadFavorites();
        
        if (isset($favorites[$userId])) {
            foreach ($favorites[$userId] as $key => $fav) {
                if ($fav['id'] === $gifId) {
                    unset($favorites[$userId][$key]);
                    $favorites[$userId] = array_values($favorites[$userId]); // Reindex
                    return $this->saveFavorites($favorites);
                }
            }
        }
        
        return false;
    }

    public function getUserFavorites($userId) {
        $favorites = $this->loadFavorites();
        return $favorites[$userId] ?? [];
    }

    public function isFavorited($userId, $gifId) {
        $userFavorites = $this->getUserFavorites($userId);
        foreach ($userFavorites as $fav) {
            if ($fav['id'] === $gifId) {
                return true;
            }
        }
        return false;
    }

    public function saveSearch($userId, $query) {
        $history = $this->loadSearchHistory();
        
        if (!isset($history[$userId])) {
            $history[$userId] = [];
        }

        // Add new search to beginning of array
        array_unshift($history[$userId], [
            'query' => $query,
            'timestamp' => time(),
            'date' => date('Y-m-d H:i:s')
        ]);

        // Keep only last 50 searches per user
        $history[$userId] = array_slice($history[$userId], 0, 50);

        return $this->saveSearchHistory($history);
    }

    public function getSearchHistory($userId) {
        $history = $this->loadSearchHistory();
        return $history[$userId] ?? [];
    }

    public function clearSearchHistory($userId) {
        $history = $this->loadSearchHistory();
        if (isset($history[$userId])) {
            unset($history[$userId]);
            return $this->saveSearchHistory($history);
        }
        return true;
    }
}
?>