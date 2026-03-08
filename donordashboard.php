/<?php
require_once 'includes/init.php';
require_once 'includes/db.php';
require_once 'includes/map-config.php';
requireRole('donor');

$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['donate_food'])) {
    $name = $mysqli->real_escape_string($_POST['food_name']);
    $category = $mysqli->real_escape_string($_POST['category']);
    $quantity = $mysqli->real_escape_string($_POST['quantity']);
    $description = $mysqli->real_escape_string($_POST['description']);
    $expiry_date = $mysqli->real_escape_string($_POST['expiry_date']);
    
    $donor_phone = $mysqli->real_escape_string($_POST['donor_phone']);
    $donor_address = $mysqli->real_escape_string($_POST['donor_address']);
    $pickup_time = isset($_POST['pickup_time']) ? $mysqli->real_escape_string($_POST['pickup_time']) : '';
    
    $pickup_latitude = !empty($_POST['pickup_latitude']) ? floatval($_POST['pickup_latitude']) : 'NULL';
    $pickup_longitude = !empty($_POST['pickup_longitude']) ? floatval($_POST['pickup_longitude']) : 'NULL';
    
    $sql = "INSERT INTO food_items (name, category, quantity, description, expiry_date, donor_id, donor_name, donor_address, donor_phone, pickup_time, pickup_latitude, pickup_longitude) 
            VALUES ('$name', '$category', '$quantity', '$description', '$expiry_date', $userId, '{$_SESSION['user_name']}', '$donor_address', '$donor_phone', '$pickup_time', $pickup_latitude, $pickup_longitude)";
    
    if ($mysqli->query($sql)) {
        $success = "Food donation submitted successfully! Waiting for admin approval.";
    } else {
        $error = "Error: " . $mysqli->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Dashboard - FDA</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <a href="index.php" class="logo">FDA</a>
            </div>
            <div class="nav-menu">
                <a href="donordashboard.php" class="nav-link active">Dashboard</a>
                <a href="food-items.php" class="nav-link">Food Items</a>
                <a href="index.php" class="nav-link">Back to Site</a>
            </div>
            <div class="nav-auth">
                <span style="color: var(--primary); font-weight: 600;">
                    Welcome, <?php echo $_SESSION['user_name']; ?> (Donor)
                </span>
                <a href="logout.php" class="btn btn-outline">Logout</a>
            </div>
        </div>
    </nav>

    <section class="dashboard">
        <div class="container">
            <h1 style="color: var(--primary); margin-bottom: 30px;">Donor Dashboard</h1>
            
            <?php if (isset($success)): ?>
                <div class="message message-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="message message-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="dashboard-stats">
                <?php
                $totalDonations = $mysqli->query("SELECT COUNT(*) as count FROM food_items WHERE donor_id = $userId")->fetch_assoc()['count'];
                $approvedDonations = $mysqli->query("SELECT COUNT(*) as count FROM food_items WHERE donor_id = $userId AND admin_approved = 1")->fetch_assoc()['count'];
                $pendingDonations = $mysqli->query("SELECT COUNT(*) as count FROM food_items WHERE donor_id = $userId AND admin_approved = 0")->fetch_assoc()['count'];
                $claimedDonations = $mysqli->query("SELECT COUNT(*) as count FROM food_items WHERE donor_id = $userId AND status = 'claimed'")->fetch_assoc()['count'];
                ?>
                
                <div class="stat-card">
                    <div class="stat-number"><?php echo $totalDonations; ?></div>
                    <div class="stat-label">Total Donations</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $approvedDonations; ?></div>
                    <div class="stat-label">Approved</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $pendingDonations; ?></div>
                    <div class="stat-label">Pending</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $claimedDonations; ?></div>
                    <div class="stat-label">Claimed</div>
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px; margin-top: 40px;">
                <!-- My Donations -->
                <div class="dashboard-section">
                    <div class="section-header">
                        <h2>My Food Donations</h2>
                        <button class="btn btn-primary" onclick="openModal('donateModal')">Donate Food</button>
                    </div>
                    
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Food Item</th>
                                    <th>Category</th>
                                    <th>Quantity</th>
                                    <th>Expiry</th>
                                    <th>Status</th>
                                    <th>Approved</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $donations = $mysqli->query("
                                    SELECT * FROM food_items 
                                    WHERE donor_id = $userId 
                                    ORDER BY created_at DESC
                                ");
                                
                                if ($donations && $donations->num_rows > 0) {
                                    while($donation = $donations->fetch_assoc()) {
                                        $statusClass = $donation['status'] == 'available' ? 'status-active' : 
                                                     ($donation['status'] == 'claimed' ? 'status-pending' : 'status-rejected');
                                        $approvedClass = $donation['admin_approved'] ? 'status-active' : 'status-pending';
                                        $approvedText = $donation['admin_approved'] ? 'Yes' : 'No';
                                        
                                        echo "<tr>
                                            <td>{$donation['name']}</td>
                                            <td>" . ucfirst($donation['category']) . "</td>
                                            <td>{$donation['quantity']}</td>
                                            <td>" . date('M d, Y', strtotime($donation['expiry_date'])) . "</td>
                                            <td><span class='status {$statusClass}'>{$donation['status']}</span></td>
                                            <td><span class='status {$approvedClass}'>{$approvedText}</span></td>
                                            <td>
                                                <div class='action-buttons'>
                                                    <a href='edit_donation.php?id={$donation['id']}' class='btn btn-warning btn-sm'>Edit</a>
                                                    <button class='btn btn-danger btn-sm' onclick='deleteDonation({$donation['id']})'>Delete</button>
                                                </div>
                                            </td>
                                        </tr>";
                                    }
                                } else {
                                    echo '<tr><td colspan="7" style="text-align: center; padding: 20px;">No donations yet</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="dashboard-section">
                    <h2>Quick Actions</h2>
                    <div style="display: flex; flex-direction: column; gap: 15px; margin-top: 20px;">
                        <button class="btn btn-primary" onclick="openModal('donateModal')">Donate Food</button>
                        <a href="food-items.php" class="btn btn-secondary">View Available Food</a>
                        <a href="index.php" class="btn btn-outline">Back to Home</a>
                    </div>
                    
                    <h3 style="margin-top: 30px;">Recent Requests</h3>
                    <?php
                    $recentRequests = $mysqli->query("
                        SELECT fr.*, fi.name as food_name, u.name as receiver_name
                        FROM food_requests fr
                        JOIN food_items fi ON fr.food_item_id = fi.id
                        JOIN users u ON fr.receiver_id = u.id
                        WHERE fi.donor_id = $userId
                        ORDER BY fr.created_at DESC
                        LIMIT 3
                    ");
                    
                    if ($recentRequests && $recentRequests->num_rows > 0) {
                        while($request = $recentRequests->fetch_assoc()) {
                            echo "<div style='background: #f8f9fa; padding: 10px; margin: 10px 0; border-radius: 5px;'>
                                    <p><strong>{$request['food_name']}</strong></p>
                                    <p>Requested by: {$request['receiver_name']}</p>
                                    <p>Status: <span class='status status-{$request['status']}'>{$request['status']}</span></p>
                                  </div>";
                        }
                    } else {
                        echo "<p>No requests yet</p>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </section>

    <div id="donateModal" class="modal">
        <div class="modal-content" style="max-width: 700px;">
            <span class="close-modal" onclick="closeModal('donateModal')">&times;</span>
            <h2>Donate Food - Set Pickup Location</h2>
            <p style="color: #666; margin-bottom: 20px;">📍 Click on the map to set your exact pickup location</p>
            
            <form method="POST" action="" id="donationForm">
                <input type="hidden" name="donate_food" value="1">
                
                <div class="form-row" style="display: flex; gap: 15px;">
                    <div class="form-group" style="flex: 2;">
                        <label for="food_name">Food Name *</label>
                        <input type="text" id="food_name" name="food_name" class="form-control" required>
                    </div>
                    
                    <div class="form-group" style="flex: 1;">
                        <label for="category">Category *</label>
                        <select id="category" name="category" class="form-control" required>
                            <option value="">Select</option>
                            <option value="vegetables">Vegetables</option>
                            <option value="fruits">Fruits</option>
                            <option value="dairy">Dairy</option>
                            <option value="grains">Grains</option>
                            <option value="prepared">Prepared Food</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row" style="display: flex; gap: 15px;">
                    <div class="form-group" style="flex: 1;">
                        <label for="quantity">Quantity *</label>
                        <input type="text" id="quantity" name="quantity" class="form-control" required placeholder="e.g., 5 kg">
                    </div>
                    
                    <div class="form-group" style="flex: 1;">
                        <label for="expiry_date">Expiry Date *</label>
                        <input type="date" id="expiry_date" name="expiry_date" class="form-control" required>
                    </div>
                </div>
                
                <!-- Donor Contact -->
                <div class="form-row" style="display: flex; gap: 15px;">
                    <div class="form-group" style="flex: 1;">
                        <label for="donor_phone">Your Phone *</label>
                        <?php 
                        $userPhone = $mysqli->query("SELECT phone FROM users WHERE id = $userId")->fetch_assoc()['phone'];
                        ?>
                        <input type="tel" id="donor_phone" name="donor_phone" class="form-control" value="<?php echo $userPhone; ?>" required>
                    </div>
                    
                    <div class="form-group" style="flex: 1;">
                        <label for="pickup_time">Preferred Pickup Time</label>
                        <input type="text" id="pickup_time" name="pickup_time" class="form-control" placeholder="e.g., 9AM-5PM">
                    </div>
                </div>
                
                <div class="form-group">
                    <label> Pin Your Pickup Location *</label>
                    <p style="font-size: 12px; color: #666; margin-bottom: 5px;">Click on the map or drag the marker to your exact location</p>
                    
                    <div id="donor-location-picker" style="height: 300px; width: 100%; border-radius: 8px; border: 1px solid #ddd; z-index: 1;"></div>
                    
                    <input type="hidden" id="pickup_latitude" name="pickup_latitude" required>
                    <input type="hidden" id="pickup_longitude" name="pickup_longitude" required>
                    
                    <div style="display: flex; gap: 10px; margin-top: 10px;">
                        <button type="button" class="btn btn-sm btn-outline" onclick="getDonorLocation()">
                            <i class="fas fa-location-arrow"></i> Use My Current Location
                        </button>
                        <span id="location-status" style="font-size: 12px; color: #28a745;"></span>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="donor_address">Full Address *</label>
                    <textarea id="donor_address" name="donor_address" class="form-control" rows="2" required></textarea>
                    <small>Address will auto-fill when you click the map</small>
                </div>
                
                <div class="form-group">
                    <label for="description">Description (Optional)</label>
                    <textarea id="description" name="description" class="form-control" rows="2"></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">Submit Donation</button>
            </form>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
    function openModal(modalId) {
        document.getElementById(modalId).style.display = 'flex';
        if (modalId === 'donateModal') {
            setTimeout(initDonorMap, 200);
        }
    }
    
    function closeModal(modalId) {
        document.getElementById(modalId).style.display = 'none';
    }
    
    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = 'none';
        }
    }
    
    let donorMap;
    let donorMarker;
    let defaultLocation = [<?php echo DEFAULT_LAT; ?>, <?php echo DEFAULT_LNG; ?>];
    
    function initDonorMap() {
        const mapContainer = document.getElementById('donor-location-picker');
        if (!mapContainer) return;
        
        if (donorMap) {
            donorMap.invalidateSize();
            return;
        }
        
        donorMap = L.map('donor-location-picker').setView(defaultLocation, <?php echo DEFAULT_ZOOM; ?>);
        
        L.tileLayer('<?php echo TILE_SERVER; ?>', {
            attribution: '<?php echo TILE_ATTRIBUTION; ?>'
        }).addTo(donorMap);
        
        donorMarker = L.marker(defaultLocation, {
            draggable: true
        }).addTo(donorMap);
        
        document.getElementById('pickup_latitude').value = defaultLocation[0];
        document.getElementById('pickup_longitude').value = defaultLocation[1];
        
        getDonorAddress(defaultLocation[0], defaultLocation[1]);
        
        donorMarker.on('dragend', function(e) {
            const pos = e.target.getLatLng();
            document.getElementById('pickup_latitude').value = pos.lat;
            document.getElementById('pickup_longitude').value = pos.lng;
            getDonorAddress(pos.lat, pos.lng);
            document.getElementById('location-status').innerHTML = '✓ Location set';
        });
        
        donorMap.on('click', function(e) {
            donorMarker.setLatLng(e.latlng);
            document.getElementById('pickup_latitude').value = e.latlng.lat;
            document.getElementById('pickup_longitude').value = e.latlng.lng;
            getDonorAddress(e.latlng.lat, e.latlng.lng);
            document.getElementById('location-status').innerHTML = '✓ Location set';
        });
        
        setTimeout(function() {
            donorMap.invalidateSize();
        }, 200);
    }
    
    function getDonorLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                const pos = [position.coords.latitude, position.coords.longitude];
                donorMap.setView(pos, <?php echo DEFAULT_ZOOM; ?>);
                donorMarker.setLatLng(pos);
                document.getElementById('pickup_latitude').value = pos[0];
                document.getElementById('pickup_longitude').value = pos[1];
                getDonorAddress(pos[0], pos[1]);
                document.getElementById('location-status').innerHTML = '✓ Using your location';
            }, function(error) {
                alert('Error getting location: ' + error.message);
            });
        } else {
            alert('Geolocation is not supported by your browser');
        }
    }
    
    function getDonorAddress(lat, lng) {
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`, {
            headers: {
                'User-Agent': 'FDA-FoodDonation-App'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.display_name) {
                document.getElementById('donor_address').value = data.display_name;
            }
        })
        .catch(error => {
            console.log('Geocoding error:', error);
        });
    }
    
    document.getElementById('donationForm')?.addEventListener('submit', function(e) {
        if (!document.getElementById('pickup_latitude').value) {
            e.preventDefault();
            alert('Please set your pickup location on the map');
        }
    });
    
    function deleteDonation(donationId) {
        if (confirm('Are you sure you want to delete this donation?')) {
            window.location.href = 'delete_donation.php?id=' + donationId;
        }
    }
    </script>
    
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>FDA Food Donation</h3>
                    <p>Bridging the gap between surplus food and those in need.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="about.php">About</a></li>
                        <li><a href="food-items.php">Food Items</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Contact</h4>
                    <ul>
                        <li><i class="fas fa-envelope"></i> info@fda.org</li>
                        <li><i class="fas fa-phone"></i> (123) 456-7890</li>
                        <li><i class="fas fa-map-marker-alt"></i> 123 Community St</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 FDA Food Donation. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>