@php
    $user = App\Models\User::find($getState());
    $address = $user ? json_decode($user->address, true) : null;
@endphp
<div x-data="{ lat: {{ $address ? $address['lat'] : 24.71999996532762 }}, lng: {{ $address ? $address['lng'] : 46.72160608431142 }} }">
    <div id="map" style="height: 400px; width: 100%;"></div>
    <button onclick="copyGoogleMapsLink()" type="button" >نسخ رابط جوجل مابس </button>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDMPSftpm4EKjd9vvPAdYjpD6VWYSJqQ4o&callback=initMap" async defer></script>
    <script>
        function initMap() {
            const mapElement = document.getElementById('map');
            const lat = parseFloat(mapElement.parentElement.getAttribute('x-data').match(/lat:\s*([\d.]+)/)[1]);
            const lng = parseFloat(mapElement.parentElement.getAttribute('x-data').match(/lng:\s*([\d.]+)/)[1]);
            
            const map = new google.maps.Map(mapElement, {
                center: { lat, lng },
                zoom: 15
            });
            
            const marker = new google.maps.Marker({
                position: { lat, lng },
                map: map,
                draggable: true
            });
            
            google.maps.event.addListener(marker, 'dragend', function(event) {
                const newLat = event.latLng.lat();
                const newLng = event.latLng.lng();
                mapElement.parentElement.__x.$data.lat = newLat;
                mapElement.parentElement.__x.$data.lng = newLng;
            });
        }
        
        function copyGoogleMapsLink() {
            const mapElement = document.getElementById('map');
            const lat = mapElement.parentElement.getAttribute('x-data').match(/lat:\s*([\d.]+)/)[1];
            const lng = mapElement.parentElement.getAttribute('x-data').match(/lng:\s*([\d.]+)/)[1];
            const url = `https://www.google.com/maps?q=${lat},${lng}`;
            navigator.clipboard.writeText(url).then(() => {
                alert('تم نسخ الرابط بنجاح');
            }).catch(err => {
            });
        }
    </script>
</div>
