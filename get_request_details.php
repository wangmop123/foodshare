<?php
require_once 'includes/init.php';

require_once 'includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    die('Access denied');
}

if (!isset($_GET['id'])) {
    die('No request ID provided');
}

$request_id = $mysqli->real_escape_string($_GET['id']);

$request = $mysqli->query("
    SELECT fr.*, fi.name as food_name, fi.quantity as available_quantity, 
           fi.expiry_date, fi.category, fi.description as food_description,
           fi.donor_phone, fi.donor_address, fi.pickup_time,
           u.name as receiver_name, u.email as receiver_email,
           d.name as donor_name
    FROM food_requests fr 
    JOIN food_items fi ON fr.food_item_id = fi.id 
    JOIN users u ON fr.receiver_id = u.id
    JOIN users d ON fi.donor_id = d.id
    WHERE fr.id = $request_id
")->fetch_assoc();

if (!$request) {
    die('Request not found');
}
?>

<style>
    .request-details h3 {
        color: var(--primary);
        margin-top: 20px;
        padding-bottom: 5px;
        border-bottom: 2px solid var(--light);
    }
    .request-details p {
        margin: 8px 0;
    }
    .action-box {
        margin-top: 20px;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 5px;
        border-left: 4px solid var(--primary);
    }
</style>

<div class="request-details">
    <h3>Food Item Information</h3>
    <p><strong>Food Name:</strong> <?php echo htmlspecialchars($request['food_name']); ?></p>
    <p><strong>Category:</strong> <?php echo ucfirst($request['category']); ?></p>
    <p><strong>Available Quantity:</strong> <?php echo htmlspecialchars($request['available_quantity']); ?></p>
    <p><strong>Expiry Date:</strong> <?php echo date('M d, Y', strtotime($request['expiry_date'])); ?></p>
    <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($request['food_description'])); ?></p>
    
    <h3>Donor Information</h3>
    <p><strong>Name:</strong> <?php echo htmlspecialchars($request['donor_name']); ?></p>
    <p><strong>Phone:</strong> <?php echo htmlspecialchars($request['donor_phone']); ?></p>
    <p><strong>Address:</strong> <?php echo nl2br(htmlspecialchars($request['donor_address'])); ?></p>
    <p><strong>Pickup Time:</strong> <?php echo htmlspecialchars($request['pickup_time']); ?></p>
    
    <h3>Receiver Information (Contact for Delivery)</h3>
    <p><strong>Name:</strong> <?php echo htmlspecialchars($request['receiver_name']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($request['receiver_email']); ?></p>
    <p><strong>Phone:</strong> <?php echo htmlspecialchars($request['receiver_phone']); ?></p>
    <p><strong>Delivery Address:</strong> <?php echo nl2br(htmlspecialchars($request['receiver_address'])); ?></p>
    
    <h3>Request Details</h3>
    <p><strong>Requested Quantity:</strong> <?php echo htmlspecialchars($request['requested_quantity']); ?></p>
    <p><strong>Urgency:</strong> 
        <span class="status status-<?php echo $request['urgency']; ?>">
            <?php echo ucfirst($request['urgency']); ?>
        </span>
    </p>
    <p><strong>Message:</strong> <?php echo nl2br(htmlspecialchars($request['message'])); ?></p>
    <p><strong>Request Date:</strong> <?php echo date('M d, Y H:i', strtotime($request['created_at'])); ?></p>
    <p><strong>Status:</strong> 
        <span class="status status-<?php echo $request['status']; ?>">
            <?php echo ucfirst($request['status']); ?>
        </span>
    </p>
    
    <div class="action-box">
        <h4>Action Required:</h4>
        <p>1. Contact receiver at: <strong><?php echo htmlspecialchars($request['receiver_phone']); ?></strong></p>
        <p>2. Delivery address: <strong><?php echo htmlspecialchars($request['receiver_address']); ?></strong></p>
        <p>3. Contact donor if needed: <strong><?php echo htmlspecialchars($request['donor_phone']); ?></strong></p>
        <p>4. Donor pickup address: <strong><?php echo htmlspecialchars($request['donor_address']); ?></strong></p>
        
        <?php if ($request['status'] == 'pending'): ?>
        <div style="margin-top: 15px; display: flex; gap: 10px;">
            <button class="btn btn-success" onclick="approveRequest(<?php echo $request_id; ?>)">Approve Request</button>
            <button class="btn btn-danger" onclick="rejectRequest(<?php echo $request_id; ?>)">Reject Request</button>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
    function approveRequest(requestId) {
        if (confirm('Approve this food request?')) {
            window.location.href = 'admindashboard.php?action=approve_request&request_id=' + requestId;
        }
    }
    
    function rejectRequest(requestId) {
        if (confirm('Reject this food request?')) {
            window.location.href = 'admindashboard.php?action=reject_request&request_id=' + requestId;
        }
    }
    
    function closeModal(modalId) {
        document.getElementById(modalId).style.display = 'none';
    }
</script>