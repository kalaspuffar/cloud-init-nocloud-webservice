<?php
class MyDB extends SQLite3
{
    function __construct()
    {
        $this->open('/rabbit_log/config.db');
    }
}

$db = new MyDB();

function guidv4() {
    $data = random_bytes(16);
    $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
    $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
}

if (isset($_GET["action"]) && $_GET["action"] == 'create') {
    $stmt = $db->prepare('INSERT INTO configs(uuid) VALUES (:uuid);');
    $stmt->bindParam(':uuid', guidv4(), SQLITE3_TEXT);
    $stmt->execute();
    header("Location:?");
    header("Refresh:0");
    die();
}

if (isset($_GET["action"]) && $_GET["action"] == 'delete') {
    $stmt = $db->prepare('DELETE FROM configs WHERE id = :id;');
    $stmt->bindParam(':id', $_GET["id"], SQLITE3_INTEGER);
    $stmt->execute();
    header("Location:?");
    die();
}

if (isset($_POST["id"])) {
    $stmt = $db->prepare('UPDATE configs SET uuid = :uuid, name = :name, '.
        'network_config = :network, vendor_data = :vendor, '.
        'user_data = :user, meta_data = :meta '.
        'WHERE id = :id;');
    $stmt->bindParam(':uuid', $_POST["uuid"], SQLITE3_TEXT);
    $stmt->bindParam(':name', $_POST["name"], SQLITE3_TEXT);
    $stmt->bindParam(':network', $_POST["network"], SQLITE3_TEXT);
    $stmt->bindParam(':vendor', $_POST["vendor"], SQLITE3_TEXT);
    $stmt->bindParam(':user', $_POST["user"], SQLITE3_TEXT);
    $stmt->bindParam(':meta', $_POST["meta"], SQLITE3_TEXT);
    $stmt->bindParam(':id', $_POST["id"], SQLITE3_INTEGER);
    $result = $stmt->execute();
    header("Refresh:0");
    die();
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
        <style>
            div {
                margin: 10px;
            }
            textarea {
                width: 100%;
                height: 300px;
            } 
        </style>
    </head>
    <body>
        <main class="container">
            <h1>Configuration list</h1>
            <table>
                <tr>
                    <th>id</th>
                    <th>uuid</th>git config --global --add safe.directory /home/woden/node5/config
                    <th>name</th>
                    <th>actions</th>
                </tr>

                <?php
                $result = $db->query('SELECT * FROM configs;');
                while($row = $result->fetchArray(SQLITE3_ASSOC)) {
                ?>
                <tr onclick="load(<?php echo $row['id']; ?>)">
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['uuid']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><a class="button" href="?action=delete&id=<?php echo $row['id']; ?>">Delete</a></td>
                </tr>
                <?php } ?>
                <tr>
                    <td></td><td></td><td></td><td><a class="button" href="?action=create">Create</a></td>
                </tr>
            </table>

            <?php
                $stmt = $db->prepare('SELECT * FROM configs WHERE id = :id;');
                $stmt->bindParam(':id', $_GET["id"], SQLITE3_INTEGER);
                $result = $stmt->execute();
                $config = $result->fetchArray(SQLITE3_ASSOC);
            ?>

            <form action="#" method="POST">
                <input type="hidden" name="id" value="<?php echo $config['id'] ?>"> 
                <input type="text" name="uuid" value="<?php echo $config['uuid'] ?>" 
                    placeholder="UUID" aria-label="UUID">
                <input type="text" name="name" value="<?php echo $config['name'] ?>" 
                    placeholder="Name" aria-label="Name">

                <details name="example">
                    <summary>Network Config</summary>
                    <textarea name="network"><?php echo $config['network_config'] ?></textarea>    
                </details>

                <details name="example">
                    <summary>Vendor data</summary>
                    <textarea name="vendor"><?php echo $config['vendor_data'] ?></textarea>    
                </details>

                <details name="example">
                    <summary>User data</summary>
                    <textarea name="user"><?php echo $config['user_data'] ?></textarea>    
                </details>

                <details name="example">
                    <summary>Meta data</summary>
                    <textarea name="meta"><?php echo $config['meta_data'] ?></textarea>    
                </details>

                <div>
                    <input type="submit" value="Update">
                </div>
            </form>
        </main>

        <script>
            function load(id) {
                document.location.href = '?id=' + id;
            }
        </script>
    </body>
</html>
