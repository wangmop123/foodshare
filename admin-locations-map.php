<?php
require_once 'includes/init.php';
require_once 'includes/db.php';
require_once 'includes/map-config.php';
requireRole('admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Locations Map - Admin</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <style>
        #admin-map {
            height: 600px;
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-top: 20px;
            z-index: 1;
        }
        
        .map-filters {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            gap: 20px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .filter-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .filter-btn.active {
            background: #2E8B57;
            color: white;
        }
        
        .filter-btn.pickup {
            background: #28a745;
            color: white;
        }
        
        .filter-btn.delivery {
            background: #ffc107;
            color: black;
        }
        
    
        .pickup-marker {
            background: #28a745; 
            border: 2px solid white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
        }
        
        .delivery-marker {
            background: #ffc107; 
            border: 2px solid white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <a href="index.php" class="logo">FDA</a>
            </div>
            <div class="nav-menu">
                <a href="admindashboard.php" class="nav-link">Dashboard</a>
                <a href="admin-locations-map.php" class="nav-link active">Locations Map</a>
                <a href="manage_users.php" class="nav-link">Users</a>
                <a href="manage_donations.php" class="nav-link">Donations</a>
            </div>
            <div class="nav-auth">
                <span style="color: var(--primary); font-weight: 600;">
                    Admin: <?php echo $_SESSION['user_name']; ?>
                </span>
                <a href="logout.php" class="btn btn-outline">Logout</a>
            </div>
        </div>
    </nav>

    <section class="dashboard">
        <div class="container">
            <h1> Food Pickup & Delivery Locations</h1>
                        
            <div class="map-filters">
                <button class="filter-btn active" onclick="filterMarkers('all')">All Locations</button>
                <button class="filter-btn pickup" onclick="filterMarkers('pickup')">Pickups Only</button>
                <button class="filter-btn delivery" onclick="filterMarkers('delivery')">Deliveries Only</button>
            </div>
            
            <div id="admin-map"></div>
        </div>
    </section>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <script>
    let map;
    let markers = [];
    
    document.addEventListener('DOMContentLoaded', function() {
        initAdminMap();
    });
    
    function initAdminMap() {
        const defaultLocation = [<?php echo DEFAULT_LAT; ?>, <?php echo DEFAULT_LNG; ?>];
        
        map = L.map('admin-map').setView(defaultLocation, <?php echo DEFAULT_ZOOM; ?>);
        
        L.tileLayer('<?php echo TILE_SERVER; ?>', {
            attribution: '<?php echo TILE_ATTRIBUTION; ?>'
        }).addTo(map);
        
        <?php
        $pickups = $mysqli->query("
            SELECT f.id, f.name, f.quantity, f.expiry_date, f.donor_name, 
                   f.donor_phone, f.donor_address, f.pickup_latitude, f.pickup_longitude,
                   DATEDIFF(f.expiry_date, CURDATE()) as days_left,
                   f.status
            FROM food_items f
            WHERE f.admin_approved = 1
            AND f.pickup_latitude IS NOT NULL
            ORDER BY f.created_at DESC
        ");
        
        while($pickup = $pickups->fetch_assoc()):
        ?>
            var pickupIcon = L.divIcon({
                className: 'pickup-marker',
                html: '<div style="background: #28a745; width: 20px; height: 20px; border-radius: 50%; border: 2px solid white;"></div>',
                iconSize: [20, 20]
            });
            
            var marker = L.marker([<?php echo $pickup['pickup_latitude']; ?>, <?php echo $pickup['pickup_longitude']; ?>], {
                icon: pickupIcon
            }).addTo(map);
            
            marker.bindPopup(`
                <div style="max-width: 250px;">
                    <h3 style="color: #28a745; margin:0 0 5px;">📍 PICKUP</h3>
                    <h4><?php echo addslashes($pickup['name']); ?></h4>
                    <p><strong>Donor:</strong> <?php echo addslashes($pickup['donor_name']); ?><br>
                    <strong>Phone:</strong> <?php echo addslashes($pickup['donor_phone']); ?><br>
                    <strong>Address:</strong> <?php echo addslashes($pickup['donor_address']); ?><br>
                    <strong>Quantity:</strong> <?php echo addslashes($pickup['quantity']); ?><br>
                    <strong>Expiry:</strong> <?php echo date('M d, Y', strtotime($pickup['expiry_date'])); ?><br>
                    <strong>Status:</strong> <?php echo $pickup['status']; ?></p>
                </div>
            `);
            
            marker.type = 'pickup';
            markers.push(marker);
        <?php endwhile; ?>
        
        <?php
        $deliveries = $mysqli->query("
            SELECT r.id, r.requested_quantity, r.urgency, r.receiver_phone, r.receiver_address,
                   r.delivery_latitude, r.delivery_longitude,
                   f.name as food_name, f.expiry_date,
                   u.name as receiver_name,
                   r.status
            FROM food_requests r
            JOIN food_items f ON r.food_item_id = f.id
            JOIN users u ON r.receiver_id = u.id
            WHERE r.delivery_latitude IS NOT NULL
            ORDER BY r.created_at DESC
        ");
        
        while($delivery = $deliveries->fetch_assoc()):
        ?>
            var deliveryIcon = L.divIcon({
                className: 'delivery-marker',
                html: '<div style="background: #ffc107; width: 20px; height: 20px; border-radius: 50%; border: 2px solid white;"></div>',
                iconSize: [20, 20]
            });
            
            var marker = L.marker([<?php echo $delivery['delivery_latitude']; ?>, <?php echo $delivery['delivery_longitude']; ?>], {
                icon: deliveryIcon
            }).addTo(map);
            
            marker.bindPopup(`
                <div style="max-width: 250px;">
                    <h3 style="color: #ffc107; margin:0 0 5px;">📦 DELIVERY</h3>
                    <h4><?php echo addslashes($delivery['food_name']); ?></h4>
                    <p><strong>Receiver:</strong> <?php echo addslashes($delivery['receiver_name']); ?><br>
                    <strong>Phone:</strong> <?php echo addslashes($delivery['receiver_phone']); ?><br>
                    <strong>Address:</strong> <?php echo addslashes($delivery['receiver_address']); ?><br>
                    <strong>Quantity:</strong> <?php echo addslashes($delivery['requested_quantity']); ?><br>
                    <strong>Status:</strong> <?php echo $delivery['status']; ?><br>
                    <strong>Urgency:</strong> <?php echo ucfirst($delivery['urgency']); ?></p>
                </div>
            `);
            
            marker.type = 'delivery';
            markers.push(marker);
        <?php endwhile; ?>
        
        if(markers.length === 0) {
            L.popup()
                .setLatLng(defaultLocation)
                .setContent("No locations found on map")
                .openOn(map);
        }
    }
    
    function filterMarkers(type) {
        document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
        event.target.classList.add('active');
        
        markers.forEach(marker => {
            if (type === 'all' || marker.type === type) {
                if (!map.hasLayer(marker)) {
                    marker.addTo(map);
                }
            } else {
                map.removeLayer(marker);
            }
        });
    }
    </script>
</body>
</html>