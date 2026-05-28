<?php
include 'db.php';
$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Track Your Order</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #map { height: 500px; width: 100%; border-radius: 15px; margin-top: 20px; border: 2px solid #ddd; }
        body { font-family: Arial, sans-serif; text-align: center; background: #f4f4f4; }
    </style>
</head>
<body>

    <h2>🚚 Delivery Live Tracking</h2>
    <p>Tracking Order ID: #<?php echo $order_id; ?></p>
    
    <div id="map"></div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        
        var map = L.map('map').setView([6.9271, 79.8612], 15);

        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        
        var riderMarker = L.marker([6.9271, 79.8612]).addTo(map)
            .bindPopup('Your Rider is here!')
            .openPopup();

        function updateLocation() {
            fetch('get_rider_location.php?order_id=<?php echo $order_id; ?>')
            .then(res => res.json())
            .then(data => {
                if(data && data.lat && data.lng) {
                    var newPos = [parseFloat(data.lat), parseFloat(data.lng)];
                    
                    
                    riderMarker.setLatLng(newPos);
                    
                    
                    map.panTo(newPos);
                }
            })
            .catch(err => console.error('Error fetching location:', err));
        }

    
        setInterval(updateLocation, 5000);
    </script>
</body>
</html>