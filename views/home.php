<?php /** @var array $data */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($data['title']) ?></title>
</head>
<body>
    <h1><?= htmlspecialchars($data['title']) ?></h1>

    <ul>
        <li>APP_NAME: <?= htmlspecialchars($data['app_name']) ?></li>
        <li>FACILITY_DEPARTMENT: <?= htmlspecialchars($data['facility_department']) ?></li>
        <li>APP_ENV: <?= htmlspecialchars($data['app_env']) ?></li>
        <li>APP_DEBUG: <?= htmlspecialchars($data['app_debug']) ?></li>
    </ul>

    <h2>Equipment List</h2>
    <?php foreach ($data['equipments'] as $equipment): ?>
        <div style="margin-bottom: 16px; padding: 12px; border: 1px solid #ccc;">
            <p><strong>ID:</strong> <?= htmlspecialchars($equipment['id']) ?></p>
            <p><strong>Name:</strong> <?= htmlspecialchars($equipment['name']) ?></p>
            <p><strong>Category:</strong> <?= htmlspecialchars($equipment['category']) ?></p>
            <p><strong>Total quantity:</strong> <?= htmlspecialchars((string)$equipment['total_quantity']) ?></p>
            <p><strong>Available quantity:</strong> <?= htmlspecialchars((string)$equipment['available_quantity']) ?></p>
            <p><strong>Status:</strong> 
                <?php if ($equipment['available_quantity'] > 0): ?>
                    <span style="color: green; font-weight: bold;">Available</span>
                <?php else: ?>
                    <span style="color: red; font-weight: bold;">Out of stock</span>
                <?php endif; ?>
            </p>
        </div>
    <?php endforeach; ?>

    <h2>API Endpoints</h2>
    <ul>
        <li><code>GET /equipments</li>
        <li><code>HEAD /equipments</li>
        <li><code>POST /reservations</li>
        <li><code>OPTIONS /reservations</li>
    </ul>
</body>
</html>