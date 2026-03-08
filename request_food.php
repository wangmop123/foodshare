<?php
require_once 'includes/init.php';
require_once 'includes/db.php';
require_once 'includes/map-config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['user_role'] !== 'receiver') {
    header("Location: index.php?error=Only receivers can request food");
    exit();
}

$receiver_id = $_SESSION['user_id'];

$receiverInfo = $mysqli->query("SELECT name, phone, address FROM users WHERE id = $receiver_id")->fetch_assoc();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $food_item_id = $mysqli->real_escape_string($_POST['food_item_id']);
    $requested_quantity = $mysqli->real_escape_string($_POST['requested_quantity']);
    $urgency = $mysqli->real_escape_string($_POST['urgency']);
    $message = $mysqli->real_escape_string($_POST['message']);
    
    $receiver_phone = $mysqli->real_escape_string($_POST['receiver_phone']);
    $receiver_address = $mysqli->real_escape_string($_POST['receiver_address']);
    
    $delivery_latitude = !empty($_POST['delivery_latitude']) ? floatval($_POST['delivery_latitude']) : 'NULL';
    $delivery_longitude = !empty($_POST['delivery_longitude']) ? floatval($_POST['delivery_longitude']) : 'NULL';
    
    $checkFood = $mysqli->query("SELECT status, admin_approved FROM food_items WHERE id = $food_item_id");
    
    if ($checkFood->num_rows == 0) {
        header("Location: food-items.php?error=Food item not found");
        exit();
    }
    
    $food = $checkFood->fetch_assoc();
    
    if ($food['status'] != 'available' || !$food['admin_approved']) {
        header("Location: food-items.php?error=Food item is no longer available");
        exit();
    }
    
    $sql = "INSERT INTO food_requests (food_item_id, receiver_id, requested_quantity, urgency, message, receiver_phone, receiver_address, delivery_latitude, delivery_longitude) 
            VALUES ($food_item_id, $receiver_id, '$requested_quantity', '$urgency', '$message', '$receiver_phone', '$receiver_address', $delivery_latitude, $delivery_longitude)";
    
    if ($mysqli->query($sql)) {
        header("Location: receiverdashboard.php?success=Food request submitted successfully! Admin will contact you.");
    } else {
        header("Location: food-items.php?error=" . urlencode($mysqli->error));
    }
    exit();
}

if (!isset($_GET['food_id'])) {
    header("Location: food-items.php?error=No food item selected");
    exit();
}

$food_id = $mysqli->real_escape_string($_GET['food_id']);
$foodQuery = $mysqli->query("
    SELECT f.*, u.name as donor_name 
    FROM food_items f 
    JOIN users u ON f.donor_id = u.id 
    WHERE f.id = $food_id AND f.status = 'available' AND f.admin_approved = 1
");

if ($foodQuery->num_rows == 0) {
    header("Location: food-items.php?error=Food item not available");
    exit();
}

$food = $foodQuery->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Food - FDA</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <a href="index.php" class="logo">FDA</a>
            </div>
            <div class="nav-menu">
                <a href="receiverdashboard.php" class="nav-link">Dashboard</a>
                <a href="food-items.php" class="nav-link">Food Items</a>
                <a href="index.php" class="nav-link">Back to Site</a>
            </div>
            <div class="nav-auth">
                <span style="color: var(--primary); font-weight: 600;">
                    Welcome, <?php echo $_SESSION['user_name']; ?> (Receiver)
                </span>
                <a href="logout.php" class="btn btn-outline">Logout</a>
            </div>
        </div>
    </nav>

    <section class="auth-section">
    <div class="container">
        <div class="auth-container" style="max-width: 700px;">
            <h2>Request Food - Set Delivery Location</h2>
            <p style="color: #666; margin-bottom: 20px;"> Click on the map to set your exact delivery location</p>
            
            <?php if (isset($_GET['error'])): ?>
                <div class="message message-error"><?php echo $_GET['error']; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" id="requestForm">
                <input type="hidden" name="food_item_id" value="<?php echo $food_id; ?>">
                
                <div style="background: #f0f8f0; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                    <h3 style="color: #2E8B57; margin: 0 0 10px;"><?php echo htmlspecialchars($food['name']); ?></h3>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        <div><strong>Category:</strong> <?php echo ucfirst($food['category']); ?></div>
                        <div><strong>Available:</strong> <?php echo $food['quantity']; ?></div>
                        <div><strong>Expiry:</strong> <?php echo date('M d, Y', strtotime($food['expiry_date'])); ?></div>
                        <div><strong>Donor:</strong> <?php echo htmlspecialchars($food['donor_name']); ?></div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label> Pin Your Delivery Location *</label>
                    <p style="font-size: 12px; color: #666; margin-bottom: 5px;">Click on the map or drag the marker to your exact location</p>
                    
                    <!-- Map Container -->
                    <div id="receiver-location-picker" style="height: 300px; width: 100%; border-radius: 8px; border: 1px solid #ddd;"></div>
                    
                    <input type="hidden" id="delivery_latitude" name="delivery_latitude" required>
                    <input type="hidden" id="delivery_longitude" name="delivery_longitude" required>
                    
                    <div style="display: flex; gap: 10px; margin-top: 10px;">
                        <button type="button" class="btn btn-sm btn-outline" onclick="getReceiverLocation()">
                            <i class="fas fa-location-arrow"></i> Use My Current Location
                        </button>
                        <span id="location-status" style="font-size: 12px; color: #28a745;"></span>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="receiver_address">Delivery Address *</label>
                    <textarea id="receiver_address" name="receiver_address" class="form-control" rows="2" required></textarea>
                    <small>Address will auto-fill when you click the map</small>
                </div>
                
                <div class="form-group">
                    <label for="receiver_phone">Your Phone Number *</label>
                    <input type="tel" id="receiver_phone" name="receiver_phone" class="form-control" 
                           value="<?php echo htmlspecialchars($receiverInfo['phone']); ?>" required>
                </div>
                
                <div class="form-row" style="display: flex; gap: 15px;">
                    <div class="form-group" style="flex: 1;">
                        <label for="requested_quantity">How much do you need? *</label>
                        <input type="text" id="requested_quantity" name="requested_quantity" class="form-control" required 
                               placeholder="e.g., 2 kg">
                    </div>
                    
                    <div class="form-group" style="flex: 1;">
                        <label for="urgency">Urgency *</label>
                        <select id="urgency" name="urgency" class="form-control" required>
                            <option value="low">Low - Within a week</option>
                            <option value="medium" selected>Medium - Within 2-3 days</option>
                            <option value="high">High - Need today</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="message">Additional Notes (Optional)</label>
                    <textarea id="message" name="message" class="form-control" rows="2"></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">Submit Request</button>
                <a href="food-items.php" class="btn btn-outline btn-block" style="margin-top: 10px;">Cancel</a>
            </form>
        </div>
    </div>
</section>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
let receiverMap;
let receiverMarker;
let defaultLocation = [<?php echo DEFAULT_LAT; ?>, <?php echo DEFAULT_LNG; ?>];

document.addEventListener('DOMContentLoaded', function() {
    initReceiverMap();
});

function initReceiverMap() {
    receiverMap = L.map('receiver-location-picker').setView(defaultLocation, <?php echo DEFAULT_ZOOM; ?>);
    
    L.tileLayer('<?php echo TILE_SERVER; ?>', {
        attribution: '<?php echo TILE_ATTRIBUTION; ?>'
    }).addTo(receiverMap);
    
    receiverMarker = L.marker(defaultLocation, {
        draggable: true
    }).addTo(receiverMap);
    
    document.getElementById('delivery_latitude').value = defaultLocation[0];
    document.getElementById('delivery_longitude').value = defaultLocation[1];
    
    getReceiverAddress(defaultLocation[0], defaultLocation[1]);
    
    receiverMarker.on('dragend', function(e) {
        const pos = e.target.getLatLng();
        document.getElementById('delivery_latitude').value = pos.lat;
        document.getElementById('delivery_longitude').value = pos.lng;
        getReceiverAddress(pos.lat, pos.lng);
        document.getElementById('location-status').innerHTML = '✓ Location set';
    });
    
    receiverMap.on('click', function(e) {
        receiverMarker.setLatLng(e.latlng);
        document.getElementById('delivery_latitude').value = e.latlng.lat;
        document.getElementById('delivery_longitude').value = e.latlng.lng;
        getReceiverAddress(e.latlng.lat, e.latlng.lng);
        document.getElementById('location-status').innerHTML = '✓ Location set';
    });
}

function getReceiverLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            const pos = [position.coords.latitude, position.coords.longitude];
            receiverMap.setView(pos, <?php echo DEFAULT_ZOOM; ?>);
            receiverMarker.setLatLng(pos);
            document.getElementById('delivery_latitude').value = pos[0];
            document.getElementById('delivery_longitude').value = pos[1];
            getReceiverAddress(pos[0], pos[1]);
            document.getElementById('location-status').innerHTML = '✓ Using your location';
        }, function(error) {
            alert('Error getting location: ' + error.message);
        });
    } else {
        alert('Geolocation is not supported by your browser');
    }
}

function getReceiverAddress(lat, lng) {
    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`, {
        headers: {
            'User-Agent': 'FDA-FoodDonation-App'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.display_name) {
            document.getElementById('receiver_address').value = data.display_name;
        }
    })
    .catch(error => {
        console.log('Geocoding error:', error);
    });
}

// Form validation
document.getElementById('requestForm')?.addEventListener('submit', function(e) {
    if (!document.getElementById('delivery_latitude').value) {
        e.preventDefault();
        alert('Please set your delivery location on the map');
    }
});
</script>
                
                <?php if (isset($_GET['error'])): ?>
                    <div class="message message-error"><?php echo $_GET['error']; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <input type="hidden" name="food_item_id" value="<?php echo $food_id; ?>">
                    
                    <!-- Food Item Info -->
                    <div class="form-group">
                        <label>Food Item</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($food['name']); ?>" readonly>
                        <small style="display: block; margin-top: 5px;">
                            <strong>Category:</strong> <?php echo ucfirst($food['category']); ?> | 
                            <strong>Available Quantity:</strong> <?php echo $food['quantity']; ?> | 
                            <strong>Expiry:</strong> <?php echo date('M d, Y', strtotime($food['expiry_date'])); ?>
                        </small>
                    </div>
                    
                    <div class="form-group">
                        <label>Donor Name</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($food['donor_name']); ?>" readonly>
                    </div>
                    
                    <!-- Receiver Contact Info (FOR ADMIN TO CONTACT RECEIVER) -->
                    <div class="form-group">
                        <label for="receiver_phone">Your Phone Number *</label>
                        <input type="tel" id="receiver_phone" name="receiver_phone" class="form-control" 
                               value="<?php echo htmlspecialchars($receiverInfo['phone']); ?>" required
                               placeholder="Admin will contact you on this number">
                        <small>This will be shared with admin for delivery coordination</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="receiver_address">Delivery Address *</label>
                        <textarea id="receiver_address" name="receiver_address" class="form-control" rows="3" required
                                  placeholder="Enter your complete address for food delivery"><?php echo htmlspecialchars($receiverInfo['address']); ?></textarea>
                        <small>Where should the admin deliver the food?</small>
                    </div>
                    
                    <!-- Request Details -->
                    <div class="form-group">
                        <label for="requested_quantity">How much do you need? *</label>
                        <input type="text" id="requested_quantity" name="requested_quantity" class="form-control" required 
                               placeholder="e.g., 2 kg, 3 packs (max: <?php echo $food['quantity']; ?>)">
                    </div>
                    
                    <div class="form-group">
                        <label for="urgency">How urgently do you need it? *</label>
                        <select id="urgency" name="urgency" class="form-control" required>
                            <option value="">Select Urgency</option>
                            <option value="low">Low - Can wait a few days</option>
                            <option value="medium" selected>Medium - Need within 2 days</option>
                            <option value="high">High - Need today/urgently</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Additional Information</label>
                        <textarea id="message" name="message" class="form-control" rows="3" 
                                  placeholder="Any special requirements, dietary restrictions, or notes for the admin..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">Submit Request</button>
                    <a href="food-items.php" class="btn btn-outline btn-block" style="margin-top: 10px;">Cancel</a>
                </form>
            </div>
        </div>
    </section> 


</body>
</html>