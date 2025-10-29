<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>

    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>

</head>
<body class="bg-gradient-to-br from-green-500 to-white-600 min-h-screen py-10 px-4">
  <main class="max-w-3xl mx-auto bg-white rounded-xl shadow-2xl overflow-hidden">
    <div class="p-8">
      <h2 class="text-3xl font-bold text-center text-gray-800 mb-8">تسجيل حساب جديد</h2>
      
      <form action="{{route('signup')}}" method="post" class="space-y-6">
        @csrf
        <div class="space-y-2">
          <label for="name" class="block text-lg font-semibold text-gray-700">الاسم الكامل</label>
          <input type="text" id="name" name="name" required 
                 class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg text-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
        </div>
        
        <div class="space-y-2">
          <label for="address" class="block text-lg font-semibold text-gray-700">عنوان المنزل</label>
          <input type="hidden" id="address" name="address" required>
        </div>
        
        <div id="map" class="h-96 w-full rounded-lg border-2 border-gray-300 mb-4"></div>
        <input type="hidden" id="latitude" name="latitude">
        <input type="hidden" id="longitude" name="longitude">
        
        <!-- إضافة حقل البريد الإلكتروني -->
        <div class="space-y-2">
          <label for="email" class="block text-lg font-semibold text-gray-700">البريد الإلكتروني</label>
          <div class="relative">
            <input type="email" id="email" name="email" required 
                   class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg text-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
              </svg>
            </div>
          </div>
        </div>
        
        <div class="space-y-2">
          <label for="phone" class="block text-lg font-semibold text-gray-700">
            رقم الجوال 
            <span class="text-green-600 font-medium text-base mr-2">يجب أن يكون الرقم مسجل على واتساب</span>
          </label>
          <div class="relative">
            <input type="tel" id="phone" name="phone" pattern="\+[0-9]{1,3}[0-9]{9,}" 
                   placeholder="مثال 96600000000+" required style="direction: rtl;"
                   class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg text-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z" />
              </svg>
            </div>
          </div>
          <span id="phone-error" class="text-red-600 text-sm hidden">يرجى إدخال رمز الدولة ورقم الجوال</span>
        </div>
        
        <div class="space-y-2">
          <label for="password" class="block text-lg font-semibold text-gray-700">كلمة المرور</label>
          <div class="relative">
            <input type="password" id="password" name="password" required 
                   class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg text-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 116 0z" clip-rule="evenodd" />
              </svg>
            </div>
          </div>
        </div>

<button type="submit" 
  style="background: linear-gradient(90deg, #b3b1b8, #21df1a);"
  class="w-full py-3 px-6 border border-transparent rounded-lg shadow-lg text-lg font-bold text-white hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transform transition hover:scale-105 mt-8">
  تسجيل حساب جديد
</button>

        
        <div class="text-center mt-6">
          <p class="text-gray-600">
            لديك حساب بالفعل؟ 
            <a href="{{route('login')}}" class="text-indigo-600 hover:text-indigo-800 font-semibold mr-1">
              تسجيل الدخول
            </a>
          </p>
        </div>
      </form>
    </div>
  </main>
  
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  
  <script>
    function initMap() {
      var map = new google.maps.Map(document.getElementById('map'), {
        center: {lat: 24.697781028628906, lng: 46.68467372601424},
        zoom: 8
      });

      var marker;

      google.maps.event.addListener(map, 'click', function(event) {
        var clickedLocation = event.latLng;
        if (!marker) {
          marker = new google.maps.Marker({
            position: clickedLocation,
            map: map
          });
        } else {
          marker.setPosition(clickedLocation);
        }
        document.getElementById('latitude').value = clickedLocation.lat();
        document.getElementById('longitude').value = clickedLocation.lng();
        document.getElementById('address').value = JSON.stringify({lat: clickedLocation.lat(), lng: clickedLocation.lng()});
      });
    }

    window.addEventListener('load', function() {
      initMap();
    });
    
    document.getElementById('phone').addEventListener('input', function() {
      const phoneInput = this.value;
      const phonePattern = /^\+[0-9]{1,3}[0-9]{9,}$/;
      const errorSpan = document.getElementById('phone-error');
      if (!phonePattern.test(phoneInput)) {
        errorSpan.classList.remove('hidden');
      } else {
        errorSpan.classList.add('hidden');
      }
    });
    
    document.addEventListener('DOMContentLoaded', function() {
      Swal.fire({
        title: 'يرجى تحديد عنوان التوصيل الخاص بك',
        text: 'لا يمكنك تغيير عنوان التوصيل الخاص بك بعد الاشتراك في النظام', 
        icon: 'warning',
        confirmButtonText: 'حسناً',
        confirmButtonColor: '#4F46E5'
      });
    });
  </script>
  
  @if ($errors->any())
      <script>
          document.addEventListener('DOMContentLoaded', function() {
              Swal.fire({
                  icon: 'error',
                  title: 'خطأ في التسجيل',
                  text: '{{ $errors->first() }}',
                  confirmButtonText: 'حسنًا',
                  confirmButtonColor: '#4F46E5'
              });
          });
      </script>
  @endif
  
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDMPSftpm4EKjd9vvPAdYjpD6VWYSJqQ4o" async defer></script>
</body>
</html>