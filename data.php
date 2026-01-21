<?php

// No.1 Function to group products by category
function groupByCategory($products) {
    $result = [];
    foreach ($products as $product) {
        $category = $product['category'];
        $name = $product['name'];
        if (!isset($result[$category])) {
            $result[$category] = [];
        }
        $result[$category][] = $name;
    }
    return $result;
}

// Sample input data
$products = [
    ["name" => "Keyboard", "category" => "Electronics"],
    ["name" => "Apple", "category" => "Fruits"],
    ["name" => "Mouse", "category" => "Electronics"],
];

print_r(groupByCategory($products));

// No.3 Function to find active users from logs
function activeUsers($logs) {
    $status = [];
    foreach ($logs as $log) {
        $user = $log['user'];
        $action = $log['action'];
        if ($action === "login") {
            $status[$user] = true;
        } elseif ($action === "logout") {
            $status[$user] = false;
        }
    }
    return array_keys(array_filter($status));
}

// Sample input data
$logs = [
    ["user"=>"andi","action"=>"login"],
    ["user"=>"budi","action"=>"login"],
    ["user"=>"andi","action"=>"logout"],
    ["user"=>"citra","action"=>"login"]
];

print_r(activeUsers($logs));

?>
