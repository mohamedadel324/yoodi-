@php
   $userSubscribe = App\Models\UserSubscribe::where('user_id', auth()->user()->id)->first();
@endphp
@if ($userSubscribe)
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
@include('includes.head')
</head>
<body>
  <div class="checkout-container">
    <h1>الدفع</h1>
    <form action="{{route('checkout.post')}}" method="post">
      @csrf
      <div class="form-group">
          <span>يرجى العلم ان تاريخ بداية الاشتراك هو تاريخ الدفع</span>
      </div>
      
      <script>
        document.addEventListener('DOMContentLoaded', function() {
          var today = new Date().toISOString().split('T')[0];
          document.getElementById('start-date').setAttribute('min', today);
        });
      </script>

      {{-- <div class="form-group">
        <label>طريقة الدفع</label>
        <select required>
          <option value="" disabled selected>اختر طريقة الدفع</option>
          <option value="visa">Visa</option>
          <option value="mastercard">Mastercard</option>
          <option value="applepay">Apple Pay</option>
        </select>
      </div> --}}
      <div class="form-group coupon-input">
        <input type="text" id="promo-code" name="promo_code" placeholder="الكوبون">
        <button type="button" class="verify-btn" id="apply-promo-code">تحقق</button>
      </div>

      <div class="price-summary">
        <div class="price-row">
          <span>الاشتراك</span>
          <span>{{ \App\Models\UserSubscribe::where('user_id', auth()->user()->id)->first()->total_price}} ريال</span>
        </div>
        <div class="price-row" id="discount-row" style="display: none;">
          <span>الخصم</span>
          <span id="discount-amount"></span>
        </div>
        <div class="price-row total">
          <span>المجموع</span>
          <span id="total-price">{{ \App\Models\UserSubscribe::where('user_id', auth()->user()->id)->first()->total_price}} ريال</span>
        </div>
      </div>
      <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

      <script>
        document.getElementById('apply-promo-code').addEventListener('click', function() {
          var promoCode = document.getElementById('promo-code').value;
          
          axios.post('{{ route('apply-promo-code') }}', {
            code: promoCode
          })
          .then(response => {
            console.log(response.data);
            if (response.data && Number.isInteger(response.data.discount)) {
              var totalPrice = {{ \App\Models\UserSubscribe::where('user_id', auth()->user()->id)->first()->total_price }};
              var discountAmount = totalPrice * (response.data.discount / 100);
              var newTotalPrice = totalPrice - discountAmount;

              document.getElementById('discount-amount').textContent = discountAmount.toFixed(2) + ' ريال';
              document.getElementById('total-price').textContent = newTotalPrice.toFixed(2) + ' ريال';
              document.getElementById('discount-row').style.display = 'block';
            }
          })
          .catch(error => {
            Swal.fire({
              icon: 'error',
              title: 'خطأ',
              text:error.response.data.error
            });
          });
        });
      </script>

      <button type="submit" class="verify-btn">تأكيد الدفع</button>
    </form>
  </div>
  
  @if ($errors->any())
    <script>
      Swal.fire({
        icon: 'error',
        title: 'خطأ',
        text: '{{ $errors->first() }}'
      });
    </script>
  @endif
</body>
</html>

@else
<script>
  window.onload = function() {
    window.location.href = "{{route('subscribe')}}";
  }
</script>
@endif
