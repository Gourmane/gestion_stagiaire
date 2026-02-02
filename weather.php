<?php 
session_start();
require_once('db.php');

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Météo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/styles.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css"/>
    <style>
        .weather-icon {
            width: 100px;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.1));
            transition: transform 0.3s ease;
        }
        .weather-icon:hover {
            transform: scale(1.1);
        }
        .temp-display {
            color: var(--primary);
            font-size: 4rem;
            font-weight: 800;
            letter-spacing: -2px;
        }
        .weather-card {
            max-width: 450px;
            margin: 0 auto;
        }
        .detail-item {
            padding: 1rem;
            border-radius: var(--radius-sm);
            background-color: #F9FAFB;
            flex: 1;
        }
    </style>
</head>
<body class="bg-body">

<div class="dashboard-content">
    
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="mb-1">Météo</h2>
            <p class="text-secondary">Consultez les conditions locales en temps réel</p>
        </div>
    </div>

    <!-- Weather Widget -->
    <div class="weather-card">
        <div class="card-custom p-4">
            
            <!-- Search -->
            <div class="search input-group mb-5">
                <input type="text" class="form-control" placeholder="Rechercher une ville..." spellcheck="false">
                <button class="btn-primary-custom" type="button">
                    <i class="bi bi-search"></i>
                </button>
            </div>

            <!-- Weather Info -->
            <div class="weather text-center">
                <div class="mb-4">
                    <img src="img/rain.png" class="weather-icon" alt="Condition">
                </div>
                
                <div class="temp-display temp mb-1">22°C</div>
                <h2 class="city h4 fw-bold text-dark mb-4">New York</h2>

                <hr class="my-4 opacity-10">

                <div class="details d-flex gap-3 mt-4">
                    <div class="detail-item d-flex align-items-center">
                        <i class="bi bi-moisture fs-3 text-primary me-3 opacity-50"></i>
                        <div class="text-start">
                            <p class="humidity fw-bold mb-0">50%</p>
                            <p class="small text-secondary mb-0">Humidité</p>
                        </div>
                    </div>

                    <div class="detail-item d-flex align-items-center">
                        <i class="bi bi-wind fs-3 text-primary me-3 opacity-50"></i>
                        <div class="text-start">
                            <p class="wind fw-bold mb-0">15 km/h</p>
                            <p class="small text-secondary mb-0">Vent</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

<script>
    const apikey = "1ea7540c78690c21c2af5448c6eca1d0";
    const apiurl = "https://api.openweathermap.org/data/2.5/weather?units=metric&q=";

    const searchBox = document.querySelector('.search input');
    const searchBtn = document.querySelector('.search button');
    const weatherIcon = document.querySelector('.weather-icon');

    async function checkweather(city){
        if (!city) return;
        try{
            const response = await fetch(apiurl + city + `&appid=${apikey}`);
            
            const cityEl = document.querySelector('.city');
            const tempEl = document.querySelector('.temp');

            if(response.status == 404){
                cityEl.innerHTML = "Ville non trouvée";
                cityEl.classList.add('text-danger');
                return;
            }

            var data = await response.json();
            
            cityEl.innerHTML = data.name;
            cityEl.classList.remove('text-danger');
            tempEl.innerHTML = Math.round(data.main.temp)  + "°C";
            document.querySelector('.humidity').innerHTML = data.main.humidity + "%";
            document.querySelector('.wind').innerHTML = data.wind.speed + " km/h";

            // Update icons based on condition
            const condition = data.weather[0].main;
            const iconMap = {
                'Clouds': 'clouds.png',
                'Clear': 'clear.png',
                'Rain': 'rain.png',
                'Drizzle': 'drizzle.png',
                'Mist': 'mist.png',
                'Snow': 'snow.png'
            };
            
            weatherIcon.src = "img/" + (iconMap[condition] || 'clear.png');

        }catch(error){
            console.error(error);
        }
    }

    searchBtn.addEventListener("click", () => checkweather(searchBox.value));
    searchBox.addEventListener("keypress", (e) => {
        if (e.key === "Enter") checkweather(searchBox.value);
    });

</script>

</body>
</html>


