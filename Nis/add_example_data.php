<?php
require_once 'db.php';

$devices = [
    ['Core-Switch-01', '192.168.1.1', '00:1A:2B:3C:4D:5E', 'Switch', 'Server Room A', 'Online'],
    ['Firewall-Main', '192.168.1.254', 'AA:BB:CC:DD:EE:FF', 'Firewall', 'Server Room A', 'Online'],
    ['Access-Point-Lobby', '192.168.10.5', '11:22:33:44:55:66', 'Access Point', 'Lobby', 'Online'],
    ['Server-Web-01', '192.168.20.10', '99:88:77:66:55:44', 'Server', 'Data Center', 'Maintenance'],
    ['Router-Branch-B', '10.0.0.1', '12:34:56:78:90:AB', 'Router', 'Branch Office B', 'Offline'],
    ['Switch-Floor-2', '192.168.1.50', 'A1:B2:C3:D4:E5:F6', 'Switch', '2nd Floor', 'Online']
];

try {
    $stmt = $pdo->prepare("INSERT INTO network_devices (device_name, ip_address, mac_address, device_type, location, status) VALUES (?, ?, ?, ?, ?, ?)");

    foreach ($devices as $d) {
        // Check if IP exists to avoid duplicates
        $check = $pdo->prepare("SELECT id FROM network_devices WHERE ip_address = ?");
        $check->execute([$d[1]]);
        if ($check->rowCount() == 0) {
            $stmt->execute($d);
            echo "Added: {$d[0]}\n";
        } else {
            echo "Skipped (Exists): {$d[0]}\n";
        }
    }
    echo "Example data added successfully.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>