  
  // @formatter:off
  let map;
  document.addEventListener("DOMContentLoaded", function() {
      map = new google.maps.Map(document.getElementById("map-google"), {
          center: { lat: -34.397, lng: 150.644 },
          zoom: 8,
      });
  });
  // @formatter:on