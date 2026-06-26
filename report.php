<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if(isset($_POST['submit'])) {

    $user_id = $_SESSION['user_id'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];

    // 🚫 Ensure GPS is captured
    if(empty($latitude) || empty($longitude)) {
        die("Location not detected. Please allow GPS.");
    }

    if(empty($_FILES['image']['name'])) {
        die("Please select an image.");
    }

    $image_name = time() . "_" . $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    $upload_path = "uploads/" . $image_name;

    if(!move_uploaded_file($image_tmp, $upload_path)) {
        die("Image upload failed.");
    }

    $sql = "INSERT INTO incidents (user_id, category, description, latitude, longitude, image)
            VALUES ('$user_id', '$category', '$description', '$latitude', '$longitude', '$image_name')";

    if($conn->query($sql) === TRUE) {
        echo "<script>alert('✅ Incident Reported Successfully!'); window.location='dashboard.php';</script>";
    } else {
        die("Database Error: " . $conn->error);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Report Incident</title>

    <!-- Leaflet Map -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .form-container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            width: 400px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
        }

        label {
            margin-top: 10px;
            display: block;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        .submit-btn {
            margin-top: 15px;
            width: 100%;
            padding: 10px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .submit-btn:hover {
            background: #45a049;
        }

        .camera-upload {
            text-align: center;
            margin-top: 10px;
            cursor: pointer;
        }

        .camera-upload img {
            width: 70px;
        }

        #imagePreview {
            display: block;
            margin: 10px auto;
            width: 120px;
            border-radius: 10px;
        }

        #map {
            height: 250px;
            margin-top: 10px;
            border-radius: 10px;
        }

        .status {
            color: orange;
            font-size: 14px;
            margin-top: 5px;
        }

        .back-btn {
    display: block;
    text-align: center;
    margin-top: 15px;
    padding: 10px;
    background: #555;
    color: white;
    text-decoration: none;
    border-radius: 6px;
}

.back-btn:hover {
    background: #333;
}
    </style>
</head>

<body>

<div class="form-container">
    <h2>Report Incident</h2>

    <form method="POST" enctype="multipart/form-data">

        <label>Category</label>
        <select name="category" required>
            <option value="">Select Category</option>
            <option>Road Damage</option>
            <option>Garbage Issue</option>
            <option>Water Leakage</option>
            <option>Street Light Problem</option>
        </select>

        <label>Description</label>
        <textarea name="description" required></textarea>

        <!-- Hidden GPS -->
        <input type="hidden" name="latitude" id="latitude">
        <input type="hidden" name="longitude" id="longitude">

        <p id="status" class="status">📍 Fetching live location...</p>

        <label>Upload Image</label>

        <label class="camera-upload">
            <img src="camera.jpg">
            <input type="file"
                   name="image"
                   accept="image/*"
                   capture="environment"
                   required
                   style="display:none;"
                   onclick="return checkLocationReady()"
                   onchange="previewImage(event)">
        </label>

        <img id="imagePreview">

        <!-- MAP -->
        <div id="map"></div>

        <button type="submit" name="submit" class="submit-btn">Submit Report</button>
    </form>
    <a href="dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
</div>

<script>

let userLat = "";
let userLng = "";
let map;
let marker;

// 📍 Live GPS tracking
window.onload = function() {
    if (navigator.geolocation) {

        navigator.geolocation.watchPosition(function(position) {

            userLat = position.coords.latitude;
            userLng = position.coords.longitude;

            document.getElementById("latitude").value = userLat;
            document.getElementById("longitude").value = userLng;

            document.getElementById("status").innerText = "✅ Location detected";

            // Load map
            if (!map) {
                map = L.map('map').setView([userLat, userLng], 16);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19
                }).addTo(map);

                marker = L.marker([userLat, userLng]).addTo(map)
                    .bindPopup("You are here")
                    .openPopup();

            } else {
                marker.setLatLng([userLat, userLng]);
                map.setView([userLat, userLng]);
            }

        }, function(error) {
            alert("Please allow location access!");
        }, {
            enableHighAccuracy: true
        });
    }
};

// 🚫 Prevent camera before GPS
function checkLocationReady() {
    if (userLat === "" || userLng === "") {
        alert("⏳ Waiting for GPS... Try again in 2 seconds.");
        return false;
    }
    return true;
}

// 📸 Image preview
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function(){
        document.getElementById('imagePreview').src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}

</script>

</body>
</html>


