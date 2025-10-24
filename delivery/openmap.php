<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Location Map - Food Donate</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"
    integrity="sha256-kLaT2GOSpHechhsozzB+flnD+zUyjE2LlfWPgU04xyI="
    crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"
    integrity="sha256-WBkoXOwTeyKclOHuWtc+i2uENFpDZ9YPdf5Hf+D7ewM="
    crossorigin=""></script>
    <link rel="stylesheet" href="../home.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
      @import url('https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap');
      
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }

      body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
      }

      header {
        background: white;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        position: sticky;
        top: 0;
        z-index: 1000;
      }

      .nav-bar a {
        background: #06C167;
      }

      .container {
        max-width: 1200px;
        margin: 30px auto;
        padding: 0 20px;
      }

      .page-title {
        text-align: center;
        margin-bottom: 30px;
      }

      .page-title h1 {
        font-size: 2.5rem;
        color: #333;
        margin-bottom: 10px;
      }

      .page-title p {
        color: #666;
        font-size: 1.1rem;
      }

      .map-wrapper {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        overflow: hidden;
        margin-bottom: 30px;
      }

      #map-container {
        width: 100%;
        height: 500px;
        position: relative;
      }

      .location-info {
        background: white;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        margin-bottom: 30px;
      }

      .info-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px;
        border-radius: 15px;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        transition: transform 0.3s ease;
      }

      .info-card:hover {
        transform: translateY(-5px);
      }

      .info-card i {
        font-size: 2rem;
        margin-right: 20px;
        opacity: 0.9;
      }

      .info-card.green {
        background: linear-gradient(135deg, #06C167 0%, #04934e 100%);
      }

      .info-card.blue {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
      }

      .info-card.orange {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
      }

      .info-content h3 {
        font-size: 0.9rem;
        margin-bottom: 5px;
        opacity: 0.9;
      }

      .info-content p {
        font-size: 1.2rem;
        font-weight: 600;
      }

      .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 30px;
      }

      .feature-card {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        text-align: center;
        transition: transform 0.3s ease;
      }

      .feature-card:hover {
        transform: translateY(-5px);
      }

      .feature-card i {
        font-size: 2.5rem;
        color: #06C167;
        margin-bottom: 15px;
      }

      .feature-card h3 {
        font-size: 1.2rem;
        color: #333;
        margin-bottom: 10px;
      }

      .feature-card p {
        color: #666;
        font-size: 0.9rem;
      }

      .controls {
        background: white;
        padding: 20px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        margin-bottom: 30px;
      }

      .btn-group {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        justify-content: center;
      }

      .btn {
        padding: 12px 30px;
        border: none;
        border-radius: 25px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 10px;
      }

      .btn-primary {
        background: linear-gradient(135deg, #06C167 0%, #04934e 100%);
        color: white;
      }

      .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(6, 193, 103, 0.4);
      }

      .btn-secondary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
      }

      .btn-secondary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
      }

      .loading {
        display: none;
        text-align: center;
        padding: 20px;
      }

      .loading.active {
        display: block;
      }

      .spinner {
        border: 4px solid #f3f3f3;
        border-top: 4px solid #06C167;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        animation: spin 1s linear infinite;
        margin: 0 auto;
      }

      @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
      }

      .weather-info {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        margin-bottom: 30px;
        text-align: center;
      }

      .weather-info h2 {
        color: #333;
        margin-bottom: 20px;
      }

      .coordinates {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 10px;
        margin-top: 15px;
        font-family: monospace;
      }

      @media screen and (max-width: 600px) {
        #map-container {
          height: 300px;
        }

        .page-title h1 {
          font-size: 1.8rem;
        }

        .btn-group {
          flex-direction: column;
        }

        .btn {
          width: 100%;
          justify-content: center;
        }
      }

      .leaflet-popup-content {
        font-family: 'Poppins', sans-serif;
        text-align: center;
      }

      .leaflet-popup-content h3 {
        color: #06C167;
        margin-bottom: 10px;
      }
    </style>
</head>
<body>
    <header>
        <div class="logo">Food <b style="color: #06C167;">Donate</b></div>
        <div class="hamburger">
            <div class="line"></div>
            <div class="line"></div>
            <div class="line"></div>
        </div>
        <nav class="nav-bar">
            <ul>
                <li><a href="delivery.php">Home</a></li>
                <li><a href="#" class="active">Map</a></li>
                <li><a href="deliverymyord.php">My Orders</a></li>
            </ul>
        </nav>
    </header>

    <script>
        const hamburger = document.querySelector(".hamburger");
        hamburger.onclick = function(){
            const navBar = document.querySelector(".nav-bar");
            navBar.classList.toggle("active");
        }
    </script>

    <div class="container">
        <div class="page-title">
            <h1><i class="fas fa-map-marked-alt"></i> Location Tracker</h1>
            <p>Find your current location and explore nearby areas</p>
        </div>

        <div class="loading active" id="loading">
            <div class="spinner"></div>
            <p style="margin-top: 15px; color: #666;">Fetching your location...</p>
        </div>

        <div class="controls">
            <div class="btn-group">
                <button class="btn btn-primary" onclick="refreshLocation()">
                    <i class="fas fa-sync-alt"></i> Refresh Location
                </button>
                <button class="btn btn-primary" onclick="shareLocation()">
                    <i class="fas fa-share-alt"></i> Share Location
                </button>
                <button class="btn btn-primary" onclick="getDirections()">
                    <i class="fas fa-directions"></i> Get Directions
                </button>
            </div>
        </div>

        <div class="map-wrapper">
            <div id="map-container"></div>
        </div>

        <div class="location-info">
            <h2 style="text-align: center; margin-bottom: 25px; color: #333;">
                <i class="fas fa-info-circle"></i> Location Details
            </h2>
            
            <div class="info-card green">
                <i class="fas fa-map-marker-alt"></i>
                <div class="info-content">
                    <h3>Current Location</h3>
                    <p id="city-name">Detecting...</p>
                </div>
            </div>

            <div class="info-card blue">
                <i class="fas fa-home"></i>
                <div class="info-content">
                    <h3>Full Address</h3>
                    <p id="address">Loading address...</p>
                </div>
            </div>

            <div class="info-card orange">
                <i class="fas fa-globe"></i>
                <div class="info-content">
                    <h3>Coordinates</h3>
                    <p id="coordinates">Getting coordinates...</p>
                </div>
            </div>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <i class="fas fa-location-arrow"></i>
                <h3>Real-time Tracking</h3>
                <p>Get your exact location with GPS accuracy</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-route"></i>
                <h3>Navigation</h3>
                <p>Get directions to any destination</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-search-location"></i>
                <h3>Area Search</h3>
                <p>Discover nearby places and services</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-share-nodes"></i>
                <h3>Share Location</h3>
                <p>Easily share your location with others</p>
            </div>
        </div>
    </div>

    <script>
      let map, marker, userLocation;

      function initMap() {
        const mapContainer = document.getElementById("map-container");
        
        navigator.geolocation.getCurrentPosition(function(position) {
          userLocation = {
            lat: position.coords.latitude,
            lng: position.coords.longitude
          };
          
          // Hide loading
          document.getElementById("loading").classList.remove("active");
          
          // Create map
          map = L.map(mapContainer).setView(userLocation, 15);
          
          // Add tile layer with better styling
          L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19,
          }).addTo(map);
          
          // Custom marker icon
          const customIcon = L.divIcon({
            html: '<i class="fas fa-map-marker-alt" style="color: #06C167; font-size: 2.5rem;"></i>',
            className: 'custom-marker',
            iconSize: [30, 42],
            iconAnchor: [15, 42]
          });
          
          // Add marker
          marker = L.marker(userLocation, {icon: customIcon}).addTo(map);
          marker.bindPopup(`
            <div style="text-align: center; padding: 10px;">
              <h3><i class="fas fa-user-check"></i> You are here!</h3>
              <p style="margin: 10px 0; color: #666;">Latitude: ${userLocation.lat.toFixed(6)}</p>
              <p style="color: #666;">Longitude: ${userLocation.lng.toFixed(6)}</p>
            </div>
          `).openPopup();
          
          // Add accuracy circle
          const accuracy = position.coords.accuracy;
          L.circle(userLocation, {
            radius: accuracy,
            fillColor: "#06C167",
            fillOpacity: 0.15,
            stroke: true,
            color: "#06C167",
            weight: 2
          }).addTo(map);
          
          // Update coordinates display
          document.getElementById("coordinates").innerHTML = 
            `${userLocation.lat.toFixed(6)}, ${userLocation.lng.toFixed(6)}`;
          
          // Get location details
          getLocationDetails(userLocation);
          
        }, function(error) {
          document.getElementById("loading").classList.remove("active");
          alert("Error: Unable to retrieve your location. Please enable location services.");
          console.error(error);
        }, {
          enableHighAccuracy: true,
          timeout: 10000,
          maximumAge: 0
        });
      }

      function getLocationDetails(location) {
        const url = `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${location.lat}&lon=${location.lng}`;
        
        fetch(url)
          .then(response => response.json())
          .then(data => {
            const cityName = data.address.city || data.address.town || data.address.village || data.address.state;
            document.getElementById("city-name").innerHTML = cityName || "Location detected";
            document.getElementById("address").innerHTML = data.display_name || "Address not available";
          })
          .catch(error => {
            console.error("Error fetching location details:", error);
            document.getElementById("city-name").innerHTML = "Location detected";
            document.getElementById("address").innerHTML = "Address unavailable";
          });
      }

      function refreshLocation() {
        document.getElementById("loading").classList.add("active");
        
        navigator.geolocation.getCurrentPosition(function(position) {
          userLocation = {
            lat: position.coords.latitude,
            lng: position.coords.longitude
          };
          
          // Update map view
          map.setView(userLocation, 15);
          marker.setLatLng(userLocation);
          
          // Update coordinates
          document.getElementById("coordinates").innerHTML = 
            `${userLocation.lat.toFixed(6)}, ${userLocation.lng.toFixed(6)}`;
          
          // Get new location details
          getLocationDetails(userLocation);
          
          document.getElementById("loading").classList.remove("active");
          
          // Show success message
          marker.openPopup();
        }, function(error) {
          document.getElementById("loading").classList.remove("active");
          alert("Unable to refresh location. Please try again.");
        });
      }

      function shareLocation() {
        if (userLocation) {
          const shareUrl = `https://www.google.com/maps?q=${userLocation.lat},${userLocation.lng}`;
          
          if (navigator.share) {
            navigator.share({
              title: 'My Location',
              text: 'Check out my current location!',
              url: shareUrl
            }).catch(err => console.log('Error sharing:', err));
          } else {
            // Fallback: copy to clipboard
            navigator.clipboard.writeText(shareUrl).then(() => {
              alert('Location link copied to clipboard!\n' + shareUrl);
            });
          }
        } else {
          alert('Location not available yet. Please wait for it to load.');
        }
      }

      function getDirections() {
        if (userLocation) {
          const destination = prompt("Enter destination address or coordinates:");
          if (destination) {
            const url = `https://www.google.com/maps/dir/?api=1&origin=${userLocation.lat},${userLocation.lng}&destination=${encodeURIComponent(destination)}`;
            window.open(url, '_blank');
          }
        } else {
          alert('Location not available yet. Please wait for it to load.');
        }
      }

      // Initialize map on page load
      window.onload = initMap;
    </script>
</body>
</html>