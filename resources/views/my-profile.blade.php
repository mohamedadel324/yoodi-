<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  @include('includes.head')
</head>
<body>
  <div class="profile-container">
    <div class="profile-header">
      <div class="profile-picture">
        <img src="{{Auth::user()->profile_image ? asset('storage/'.Auth::user()->profile_image) : 'https://via.placeholder.com/150'}}" alt="صورة الملف الشخصي">
        <div class="edit-picture">
          <i class="fas fa-camera"></i>
        </div>
      </div>
      <div class="profile-info">
        <h1>{{Auth::user()->name}}</h1>
        <p>#00{{Auth::user()->id}}</p>
        @php
            use Carbon\Carbon;
            $subscriptionEndDate = Auth::user()->subscription_end_date ? Carbon::parse(Auth::user()->subscription_end_date) : null;
            $daysLeft = $subscriptionEndDate ? Carbon::now()->diffInDays($subscriptionEndDate, false) : null;
        @endphp

        @if(!$subscriptionEndDate || $daysLeft < 0)
            <p style="color: red;">يجب عليك التجديد. يرجى الذهاب للدفع.</p>
        @else
            <p style="color: #54b948; animation: flash 1s infinite;">{{ $daysLeft }} يوم  علي الانتهاء</p>
        @endif
        <style>
          @keyframes flash {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
          }
        </style>
      </div>
    </div>
    <div class="nav-tabs">
      <div class="nav-tab active" data-tab="subscription">الباقة الحالية</div>
      <div class="nav-tab" data-tab="meals"> الوجبات</div>
      <div class="nav-tab" data-tab="payments">سجل الدفع</div>
      <div class="nav-tab" data-tab="profile">تعديل الملف الشخصي</div>
    </div>
    @php
        $userSubscribe = App\Models\UserSubscribe::where('user_id', Auth::user()->id)->first();
    @endphp
    @if ($userSubscribe)
    <div id="subscription" class="tab-content active">
      <div class="subscription-card">
        <h3>{{ \App\Models\UserSubscribe::where('user_id', Auth::user()->id)->first()->plan->name }}</h3>
        <p>تاريخ البدء: {{Auth::user()->subscription_start_date ? Carbon::parse(Auth::user()->subscription_start_date)->format('d/m/Y') : 'يرجى الاشتراك'}}</p>
        <p>تاريخ الانتهاء: {{Auth::user()->subscription_end_date ? Carbon::parse(Auth::user()->subscription_end_date)->format('d/m/Y') : 'يرجى الاشتراك'}}</p>
      </div>
      <button class="upgrade-btn" onclick="window.location.href='{{route('checkout')}}'" >تفعيل الباقة</button>
      @if(Auth::user()->subscription_end_date)
          <p style="text-align: center; color: #666; margin-top: 10px;">يمكنك التجديد بعد تاريخ {{ Carbon::parse(Auth::user()->subscription_end_date)->format('d/m/Y') }}</p>
        @endif
      </div>
    @else
      <script>
        window.location.href = "{{route('subscribe')}}";
      </script>
    @endif
    <div id="meals" class="tab-content">
      @if(auth()->user()->subscription_end_date && auth()->user()->subscription_end_date > now())
        <h2 style="text-align: center; margin-bottom: 20px;">سجل الطلبات</h2>
        
        <table class="order-meal-table" style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
          <thead>
            <tr style="background-color: #f2f2f2;">
              <th style="padding: 10px; border: 1px solid #ddd;">اليوم</th>
              <th style="padding: 10px; border: 1px solid #ddd;">الوجبة</th>
              <th style="padding: 10px; border: 1px solid #ddd;">ملاحظات</th>
            </tr>
          </thead>
          <tbody>
            @php
              $orderMeals = \App\Models\OrderMeal::where('user_id', auth()->id())->get();
            @endphp
            @foreach($orderMeals as $orderMeal)
            <tr>
              <td style="padding: 10px; border: 1px solid #ddd;">{{ \Carbon\Carbon::parse($orderMeal->created_at)->format('l') }}</td>
              <td style="padding: 10px; border: 1px solid #ddd;">{{ $orderMeal->meal->name }}</td>
              <td style="padding: 10px; border: 1px solid #ddd;">{{ $orderMeal->notes }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
                <button class="choose-meals-btn" onclick="window.location.href='{{route('meals')}}'">اختيار الوجبات</button>

      @else
        <h2 style="text-align: center; margin-bottom: 20px;"> يرجى الذهاب للدفع لتتمكن من اختيار الوجبات</h2>
        <a href="{{route('checkout')}}" style="text-decoration: none" class="choose-meals-btn">الذهاب للدفع</a>
      @endif
    </div>
    <div id="payments" class="tab-content">
      <table class="payment-history">
        <thead>
          <tr>
            <th>التاريخ</th>
            <th>الباقة</th>
            <th>المبلغ</th>
            <th>حالة الدفع</th>
            <th> رقم الاشتراك</th>
            <th> حالة الاشتراك</th>
            <th> نوع الدفع</th>
            <th> رقم الدفع</th>
          </tr>
        </thead>
        <tbody>
          @php
            $payments = App\Models\Payment::where('user_id', Auth::user()->id)->get();
          @endphp
          @if($payments->count() > 0)
          @foreach ($payments as $payment)
          <tr>
            <td>{{$payment->payment_date}}</td>
            @php
              $plan = App\Models\Plan::where('id', $payment->plan_id)->first();
            @endphp
            <td>{{$plan->name}}</td>
            <td>{{$payment->payment_amount}}</td>
            <td>{{$payment->payment_status}}</td>
            <td>#{{$payment->id}}</td>
            <td>{{$payment->payment_status}}</td>
            <td>{{$payment->payment_method}}</td>
            <td>{{$payment->invoice_id}}</td>
          </tr>
          @endforeach
          @else
            <tr>
              <td colspan="8" style="text-align: center;">لا يوجد سجلات دفع</td>
            </tr>
          @endif
          <!-- Add more payment records -->
        </tbody>
      </table>
    </div>

    <div id="profile" class="tab-content">
      <form action="{{route('profile.update')}}" method="post" class="edit-form">
        @csrf
        <div class="form-group">
          <label>الاسم</label>
          <input type="text" name="name" value="{{Auth::user()->name}}">
        </div>
        <div class="form-group">
          <label>رقم الجوال</label>
          <input type="tel" name="phone" value="{{Auth::user()->phone}}">
        </div>
        <!--<div class="form-group">-->
        <!--  <label>العنوان</label>-->
        <!--  <input type="hidden" id="address" name="address" value="{{ Auth::user()->address }}">-->
        <!--  <div id="map" style="height: 400px; width: 100%;"></div>-->
        <!--</div>-->
        <!--<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDMPSftpm4EKjd9vvPAdYjpD6VWYSJqQ4o&callback=initMap" async defer></script>-->
        <!--<script>-->
        <!--  function initMap() {-->
        <!--    const addressData = {!! Auth::user()->address!!};-->
        <!--    const map = new google.maps.Map(document.getElementById('map'), {-->
        <!--      center: { lat: addressData.lat, lng: addressData.lng },-->
        <!--      zoom: 15-->
        <!--    });-->
            
        <!--    const marker = new google.maps.Marker({-->
        <!--      position: { lat: addressData.lat, lng: addressData.lng },-->
        <!--      map: map,-->
        <!--      draggable: true-->
        <!--    });-->
        <!--    google.maps.event.addListener(marker, 'dragend', function(event) {-->
        <!--      document.getElementById('address').value = JSON.stringify({-->
        <!--        lat: event.latLng.lat(),-->
        <!--        lng: event.latLng.lng()-->
        <!--      });-->
        <!--    });-->
        <!--  }-->
        <!--</script>-->
        <div class="form-group">
          <label>كلمة المرور</label>
          <input type="password" name="password">
        </div>
        <button type="submit" class="save-btn">حفظ التغييرات</button>
      </form>
        <a href="{{ route('logout') }}">
            
        <button style="background: red; color: white; border: none; border-radius: 25px; padding: 12px 24px; font-weight: 500; cursor: pointer; margin-top: 10px;"> تسجيل الخروج</button>
        </a>
<!-- Add SweetAlert2 CDN in your page head (or import it properly) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Delete Account Button -->
<button onclick="confirmDelete()" style="background: red; color: white; border: none; border-radius: 25px; padding: 12px 24px; font-weight: 500; cursor: pointer; margin-top: 10px;">
    حذف الحساب
</button>

<!-- Hidden form that submits the request -->
<form id="delete-account-form" action="{{ route('delete_account') }}" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<!-- SweetAlert Confirm Function -->
<script>
    function confirmDelete() {
        Swal.fire({
            title: 'هل أنت متأكد؟',
            text: "لا يمكنك التراجع بعد حذف الحساب!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'نعم، احذف الحساب',
            cancelButtonText: 'إلغاء'
        }).then((result) => {
            if (result.isConfirmed) {
                // Submit the hidden form
                document.getElementById('delete-account-form').submit();
            }
        });
    }
</script>

    </div>
  </div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if ($errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'error',
                title: 'خطأ  ',
                text: '{{ $errors->first() }}',
                confirmButtonText: 'حسنًا'
            });
        });
    </script>
@endif
@if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: '{{ session('success') }}',
            showConfirmButton: true,
            timer: 3000
        });
    </script>
@endif
  <script>
    // Tab switching functionality
    const tabs = document.querySelectorAll('.nav-tab');
    const contents = document.querySelectorAll('.tab-content');

    tabs.forEach(tab => {
      tab.addEventListener('click', () => {
        // Remove active class from all tabs and contents
        tabs.forEach(t => t.classList.remove('active'));
        contents.forEach(c => c.classList.remove('active'));

        // Add active class to clicked tab and corresponding content
        tab.classList.add('active');
        document.getElementById(tab.dataset.tab).classList.add('active');
      });
    });

    // Profile picture upload
    const editPicture = document.querySelector('.edit-picture');
    editPicture.addEventListener('click', () => {
      const input = document.createElement('input');
      input.type = 'file';
      input.accept = 'image/*';
      input.onchange = (e) => {
        const file = e.target.files[0];
        if (file) {
          const form = document.createElement('form');
          form.action = "{{ route('profile.update-picture') }}";
          form.method = 'post';
          form.enctype = 'multipart/form-data';
          
          const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
          const csrfInput = document.createElement('input');
          csrfInput.type = 'hidden';
          csrfInput.name = '_token';
          csrfInput.value = csrfToken;
          form.appendChild(csrfInput);

          const fileInput = document.createElement('input');
          fileInput.type = 'hidden';
          fileInput.name = 'profile_image';
          form.appendChild(fileInput);

          const formData = new FormData(form);
          formData.append('profile_image', file);

          fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
              'X-CSRF-TOKEN': csrfToken
            }
          }).then(response => {
            if (response.ok) {
              window.location.reload();
            } else {
              console.error('Failed to upload image');
            }
          }).catch(error => {
            console.error('Error:', error);
          });
        }
      };
      input.click();
    });
  </script>
  @include('components.chat')
</body>
</html>







