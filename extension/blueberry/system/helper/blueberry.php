<?php

// Debugging: Dump and Die
if (!function_exists('dd')) {
    function dd($data)
    {
        echo '<pre style="background:#111; color:#0f0; padding:15px; z-index:99999; position:relative;">';
        var_dump($data);
        echo '</pre>';
        die();
    }
}

// Debugging: Dump without terminating
if (!function_exists('dump')) {
    function dump($data)
    {
        echo '<pre style="background:#222; color:#fff; padding:15px;">';
        var_dump($data);
        echo '</pre>';
    }
}

// Get the first defined attributes from product attributes
if (!function_exists('getFirstAttributes')) {
    function getFirstAttributes($array, $limit = 3): array
    {
        $results = [];
        
        foreach ($array as $group) {
            if (isset($group['attribute']) && is_array($group['attribute'])) {
                foreach ($group['attribute'] as $attr) {
                    $results[] = [
                        'attribute_id' => $attr['attribute_id'] ?? null,
                        'name' => $attr['name'] ?? null,
                        'text' => $attr['text'] ?? null
                    ];
                    
                    // Stop looping as soon as we reach the desired limit
                    if (count($results) >= $limit) {
                        return $results;
                    }
                }
            }
        }
        
        return $results;
    }
    
    // Debugging: Dump without terminating
    if (!function_exists('extractProductTags')) {
        function extractProductTags($tags, $object): array
        {
            $results = [];
            
            if ($tags) {
                $tags = explode(',', $tags);
                
                foreach ($tags as $tag) {
                    $results[] = [
                        'tag' => trim($tag),
                        'href' => $object->url->link('product/search', 'language='.$object->config->get('config_language').'&tag='.trim($tag))
                    ];
                }
            }
            
            return $results;
        }
    }
}
