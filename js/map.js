//MapBox
mapboxgl.accessToken = 'pk.eyJ1IjoiZWRuYXhmbG93IiwiYSI6ImNrZGh5aGJ5dzJrMjgzM3J4dTVwcXQ5cTYifQ.kCFdZi5o3m3vCIzADRTliQ';

var map = new mapboxgl.Map({
    container: 'map',
    style: 'mapbox://styles/ednaxflow/ckdhwuoa9016m1ilswffw60fq',
    center: [103.670621, 1.517461],
    zoom: 17
});

var marker = new mapboxgl.Marker()
    .setLngLat([103.67069, 1.51755])
    .addTo(map);



/* Google Map
  <script defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDyUCA0uIAGbOeXwFNbjvzKXPCnpUwqcGg&callback=initMap"></script>

function initMap() {
  var uluru = { lat: 1.517595, lng: 103.670795 }; //1.517595, 103.670795

  var map = new google.maps.Map(document.getElementById('map'), { zoom: 17.3, center: uluru });

  var marker = new google.maps.Marker({ position: uluru, map: map });
}
*/