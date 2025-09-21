<?php
http_response_code(200);
header("Content-Type: text/plain");

class MyDB extends SQLite3
{
    function __construct()
    {
        $this->open('/rabbit_log/config.db');
    }
}

$pathParts = explode('/', $_SERVER["REQUEST_URI"]);

$db = new MyDB();
$stmt = $db->prepare('SELECT * FROM configs WHERE uuid = :uuid;');
$stmt->bindParam(':uuid', $pathParts[1], SQLITE3_TEXT);
$result = $stmt->execute();
$config = $result->fetchArray(SQLITE3_ASSOC);

if ($pathParts[2] == 'network-config') {
    echo $config['network_config'];
}
if ($pathParts[2] == 'vendor-data') {
    echo $config['vendor_data'];
}
if ($pathParts[2] == 'user-data') {
    echo $config['user_data'];
}
if ($pathParts[2] == 'meta-data') {
    echo $config['meta_data'];
}

$flowLogger->info("MetaData", [
    "method" => $_SERVER["REQUEST_METHOD"] ?? "",
    "uri" => $_SERVER["REQUEST_URI"] ?? "",
    "protocol" => $_SERVER["SERVER_PROTOCOL"] ?? "",
    "remote_addr" => $_SERVER["REMOTE_ADDR"] ?? "",
    "user_agent" => $_SERVER["HTTP_USER_AGENT"] ?? "",
]);