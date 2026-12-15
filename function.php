<?php

function formatPrice($price) {
    return "Rs. " . $price;
}

function getProductsUnderPrice($products, $maxPrice) {
    return array_filter($products, function($p) use ($maxPrice) {
        return $p["price"] <= $maxPrice;
    });
}

// Fixed, safe list of categories (used by the form and the filter).
function courseCategories() {
    return ['Web Development', 'Web Design', 'Programming'];
}
