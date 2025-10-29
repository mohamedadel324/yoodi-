@if(auth()->user()->subscription_end_date < now())
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
@include('includes.head')
@include('includes.head')
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>

  <main class="sub-section">
  <style>

/* Container */
.back-btn {
     display: flex;
     align-items: center;
     justify-content: center;
     text-decoration: none;
     background-color: #007BFF; /* لون الزر */
     color: #fff; /* لون النص */
     padding: 10px 20px;
     border-radius: 8px;
     font-size: 16px;
     font-weight: bold;
     transition: background-color 0.3s ease, transform 0.2s ease;
     box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
   }

   .back-btn:hover {
     background-color: #0056b3; /* لون عند التحويم */
     transform: translateY(-2px); /* تأثير الحركة */
   }

   .back-btn-icon {
     margin-left: 8px;
     font-size: 20px;
     display: flex;
     align-items: center;
   }

   .back-btn-text {
     display: flex;
     align-items: center;
   }

   </style>




    <div class="sub-container">
      <a href="{{ route('subscribe') }}" class="back-btn">
        <span class="back-btn-icon material-icons">arrow_back</span>
        <span class="back-btn-text">الرجوع</span>
      </a>
      <h2>تغيير عنوانك </h2>

      <form action="{{ route('address.update') }}" method="POST">
        @csrf
        <input type="hidden" name="address" value="{{ Auth::user()->address }}">
<div id="map" style="height: 400px; width: 100%; margin-bottom: 20px;"></div>
<input type="hidden" id="selected_address" name="address">

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyD2ZGs95Dw4HqCp8karqy92W-0OucI-VDQ&callback=initMap" async defer></script>
<script>
    function initMap() {
        const defaultAddress = {!! auth()->user()->address !!};
        const map = new google.maps.Map(document.getElementById('map'), {
            center: {lat: defaultAddress.lat, lng: defaultAddress.lng},
            zoom: 11
        });

        const marker = new google.maps.Marker({
            position: {lat: defaultAddress.lat, lng: defaultAddress.lng},
            map: map,
            draggable: true
        });

        document.getElementById('selected_address').value = JSON.stringify(defaultAddress);

        google.maps.event.addListener(marker, 'dragend', function(event) {
            document.getElementById('selected_address').value = JSON.stringify({
                lat: event.latLng.lat(),
                lng: event.latLng.lng()
            });
        });

        map.addListener('click', function(event) {
            marker.setPosition(event.latLng);
            document.getElementById('selected_address').value = JSON.stringify({
                lat: event.latLng.lat(),
                lng: event.latLng.lng()
            });
        });
    }
</script>

        <button type="submit" class="sub-btn">تغيير العنوان</button>
      </form>
    </div>
  </main>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if ($errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'error',
                title: 'خطأ في الاشتراك',
                text: '{{ $errors->first() }}',
                confirmButtonText: 'حسنًا'
            });
        });
    </script>
@endif
@if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: 'تم تغيير العنوان بنجاح',
                icon: 'success',
                confirmButtonText: 'حسنًا'
            });
        });
    </script>
@endif
</body>
</html>
@else
  <div class="sub-section" style="display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f8f9fa;">
    <div class="sub-container" style="text-align: center; background: #fff; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
      <h2 style="font-size: 24px; color: #333; margin-bottom: 20px;">انت مشترك بالفعل</h2>
      <p style="font-size: 18px; color: #666;">إذا اردت تغيير العنوان يرجى التواصل مع الدعم او الانتظار حتى نهاية الاشتراك</p>
    </div>
  </div>
@endif
