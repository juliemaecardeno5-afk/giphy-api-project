<?php
class GiphyAPI {
    private $api_key;
    private $base_url = 'https://api.giphy.com/v1/';

    public function __construct($api_key) {
        $this->api_key = $api_key;
    }

    public function trending($limit = 25, $offset = 0) {
        return $this->makeRequest('gifs/trending', [
            'limit' => $limit,
            'offset' => $offset
        ]);
    }

    public function search($query, $limit = 25, $offset = 0) {
        return $this->makeRequest('gifs/search', [
            'q' => $query,
            'limit' => $limit,
            'offset' => $offset
        ]);
    }

    public function getById($id) {
        return $this->makeRequest("gifs/{$id}");
    }

    public function getMultipleByIds($ids) {
        return $this->makeRequest('gifs', [
            'ids' => implode(',', $ids)
        ]);
    }

    // Add the missing random method
    public function random($tag = '', $rating = 'g') {
        $params = ['rating' => $rating];
        if (!empty($tag)) {
            $params['tag'] = $tag;
        }
        return $this->makeRequest('gifs/random', $params);
    }

    // Add trending searches method
    public function trendingSearches($limit = 10) {
        return $this->makeRequest('trending/searches', [
            'limit' => $limit
        ]);
    }

    // Add search suggestions method
    public function searchSuggestions($query, $limit = 10) {
        return $this->makeRequest('gifs/search/tags', [
            'q' => $query,
            'limit' => $limit
        ]);
    }

    // Add categories method
    public function categories($limit = 25, $offset = 0) {
        return $this->makeRequest('gifs/categories', [
            'limit' => $limit,
            'offset' => $offset
        ]);
    }

    // Add subcategories method
    public function subcategories($category, $limit = 25, $offset = 0) {
        return $this->makeRequest("gifs/categories/{$category}", [
            'limit' => $limit,
            'offset' => $offset
        ]);
    }

    // Add GIFs by category method
    public function gifsByCategory($category, $limit = 25, $offset = 0) {
        return $this->makeRequest("gifs/categories/{$category}/gifs", [
            'limit' => $limit,
            'offset' => $offset
        ]);
    }

    // Add stickers methods
    public function trendingStickers($limit = 25, $offset = 0) {
        return $this->makeRequest('stickers/trending', [
            'limit' => $limit,
            'offset' => $offset
        ]);
    }

    public function searchStickers($query, $limit = 25, $offset = 0) {
        return $this->makeRequest('stickers/search', [
            'q' => $query,
            'limit' => $limit,
            'offset' => $offset
        ]);
    }

    public function randomSticker($tag = '', $rating = 'g') {
        $params = ['rating' => $rating];
        if (!empty($tag)) {
            $params['tag'] = $tag;
        }
        return $this->makeRequest('stickers/random', $params);
    }

    // Add translate method
    public function translate($query, $weirdness = 1) {
        return $this->makeRequest('gifs/translate', [
            's' => $query,
            'weirdness' => $weirdness
        ]);
    }

    private function makeRequest($endpoint, $params = []) {
        $params['api_key'] = $this->api_key;
        $url = $this->base_url . $endpoint . '?' . http_build_query($params);
        
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYPEER => false, // Added for better compatibility
            CURLOPT_USERAGENT => 'GiphyAPI-PHP-Client/1.0'
        ]);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($http_code === 200) {
            return json_decode($response, true);
        } else {
            // Log error for debugging
            error_log("Giphy API Error: HTTP $http_code - $error - URL: $url");
        }
        
        return [
            'data' => [], 
            'pagination' => [], 
            'meta' => [
                'status' => $http_code,
                'msg' => 'Request failed'
            ]
        ];
    }
}
?>