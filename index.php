<?php
// db connection
$servername = "localhost";
$username = "ukrfhh29eellf";
$password = "jua2ursxz7gb";
$database = "dbmiyvszhhnffq";
 
$conn = new mysqli($servername, $username, $password, $database);
 
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
 
// Handle Booking Form Submission
$booking_success = false;
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['book_now'])) {
    $hotel_id = $_POST['hotel_id'];
    $guest_name = $_POST['guest_name'];
    $guest_email = $_POST['guest_email'];
    $phone = $_POST['phone'];
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];
    $guests = $_POST['guests'];
 
    $stmt = $conn->prepare("INSERT INTO bookings (hotel_id, guest_name, guest_email, phone, checkin, checkout, guests) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssssi", $hotel_id, $guest_name, $guest_email, $phone, $checkin, $checkout, $guests);
 
    if ($stmt->execute()) {
        $booking_success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sheraton Clone - Hotel Booking</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f7f9fc; }
    .hotel-card img { height: 200px; object-fit: cover; }
  </style>
</head>
<body>
 
<div class="container py-4">
 
  <h1 class="text-center mb-4">🏨 Sheraton Clone Hotel Booking</h1>
 
  <?php if ($booking_success): ?>
      <div class="alert alert-success text-center" role="alert">
          🎉 <strong>Booking Successful!</strong> Your reservation has been confirmed.<br>
          Thank you for booking with us.<br>
          Redirecting to homepage...
      </div>
      <script>
          setTimeout(function() {
              window.location.href = "index.php";
          }, 3000);
      </script>
  <?php endif; ?>
 
  <!-- Search Form -->
  <form method="GET" class="row g-2 mb-4">
    <div class="col-md-3">
      <input type="text" name="city" class="form-control" placeholder="Enter destination" required>
    </div>
    <div class="col-md-3">
      <input type="date" name="checkin" class="form-control" required>
    </div>
    <div class="col-md-3">
      <input type="date" name="checkout" class="form-control" required>
    </div>
    <div class="col-md-3">
      <button type="submit" class="btn btn-primary w-100">Search Hotels</button>
    </div>
  </form>
 
  <?php
  // Handle Search
  if (isset($_GET['city'])) {
      $city = $_GET['city'];
      $sql = "SELECT * FROM hotels WHERE city LIKE ?";
      $stmt = $conn->prepare($sql);
      $like = "%$city%";
      $stmt->bind_param("s", $like);
      $stmt->execute();
      $result = $stmt->get_result();
 
      if ($result->num_rows > 0) {
          echo '<div class="row">';
          while ($row = $result->fetch_assoc()) {
              echo '
              <div class="col-md-4 mb-4">
                  <div class="card hotel-card shadow-sm">
                      <img src="'.$row['image'].'" class="card-img-top" alt="'.$row['name'].'">
                      <div class="card-body">
                          <h5 class="card-title">'.$row['name'].'</h5>
                          <p class="card-text">'.$row['description'].'</p>
                          <p><strong>City:</strong> '.$row['city'].'<br>
                             <strong>Price:</strong> Rs '.$row['price'].' / night<br>
                             <strong>Rating:</strong> ⭐ '.$row['rating'].'</p>
                          <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#bookModal'.$row['id'].'">Book Now</button>
                      </div>
                  </div>
              </div>';
 
              // Booking Modal
              echo '
              <div class="modal fade" id="bookModal'.$row['id'].'" tabindex="-1">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <form method="POST" class="p-3">
                      <div class="modal-header">
                        <h5 class="modal-title">Book '.$row['name'].'</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <input type="hidden" name="hotel_id" value="'.$row['id'].'">
                        <div class="mb-2">
                          <label>Your Name</label>
                          <input type="text" name="guest_name" class="form-control" required>
                        </div>
                        <div class="mb-2">
                          <label>Email</label>
                          <input type="email" name="guest_email" class="form-control" required>
                        </div>
                        <div class="mb-2">
                          <label>Phone</label>
                          <input type="text" name="phone" class="form-control" required>
                        </div>
                        <div class="mb-2">
                          <label>Check-in</label>
                          <input type="date" name="checkin" class="form-control" required>
                        </div>
                        <div class="mb-2">
                          <label>Check-out</label>
                          <input type="date" name="checkout" class="form-control" required>
                        </div>
                        <div class="mb-2">
                          <label>Guests</label>
                          <input type="number" name="guests" class="form-control" value="1" min="1" required>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="submit" name="book_now" class="btn btn-primary">Confirm Booking</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>';
          }
          echo '</div>';
      } else {
          echo '<div class="alert alert-warning text-center">No hotels found in "'.$city.'".</div>';
      }
  }
  ?>
 
</div>
 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
 
