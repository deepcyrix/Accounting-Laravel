// @formatter:off
document.addEventListener("DOMContentLoaded", function() {
    mapboxgl.accessToken = 'pk.eyJ1IjoiY29kZWNhbG0iLCJhIjoiSzRiOVJvQSJ9.BUVkTT6IYs83xSUs4H7bjQ';
    var map = new mapboxgl.Map({
        container: 'map-simple',
        style: 'mapbox://styles/mapbox/streets-v11',
        zoom: 13,
        center: [13.404900, 52.518827],
    });
});
// @formatter:on

// @formatter:off
document.addEventListener("DOMContentLoaded", function() {
    mapboxgl.accessToken = 'pk.eyJ1IjoiY29kZWNhbG0iLCJhIjoiSzRiOVJvQSJ9.BUVkTT6IYs83xSUs4H7bjQ';
    var map = new mapboxgl.Map({
        container: 'map-light',
        style: 'mapbox://styles/mapbox/light-v10',
        zoom: 11,
        center: [-0.2416782, 51.5285582],
    });
});
// @formatter:on

// @formatter:off
document.addEventListener("DOMContentLoaded", function() {
    mapboxgl.accessToken = 'pk.eyJ1IjoiY29kZWNhbG0iLCJhIjoiSzRiOVJvQSJ9.BUVkTT6IYs83xSUs4H7bjQ';
    var map = new mapboxgl.Map({
        container: 'map-markers',
        style: 'mapbox://styles/mapbox/light-v10',
        zoom: 1,
        center: [0, 0],
    });
    new mapboxgl.Marker({ color: "#206bc4" }).setLngLat([-58.666667, -34.58333333]).addTo(map);
    new mapboxgl.Marker({ color: "#206bc4" }).setLngLat([16.366667, 48.2]).addTo(map);
    new mapboxgl.Marker({ color: "#206bc4" }).setLngLat([116.383333, 39.91666667]).addTo(map);
    new mapboxgl.Marker({ color: "#206bc4" }).setLngLat([149.133333, -35.26666667]).addTo(map);
    new mapboxgl.Marker({ color: "#206bc4" }).setLngLat([58.583333, 23.61666667]).addTo(map);
    new mapboxgl.Marker({ color: "#206bc4" }).setLngLat([-77, 38.883333]).addTo(map);
});
// @formatter:on

// @formatter:off
document.addEventListener("DOMContentLoaded", function() {
    mapboxgl.accessToken = 'pk.eyJ1IjoiY29kZWNhbG0iLCJhIjoiSzRiOVJvQSJ9.BUVkTT6IYs83xSUs4H7bjQ';
    var map = new mapboxgl.Map({
        container: 'map-card',
        style: 'mapbox://styles/mapbox/satellite-v9',
        zoom: 1,
        center: [0, 0],
    });
});
// @formatter:on