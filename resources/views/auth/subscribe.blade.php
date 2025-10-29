@if(auth()->user()->subscription_end_date < now())
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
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
      <a href="{{ route('address') }}" class="back-btn">
        <span class="back-btn-icon material-icons">arrow_back</span>
        <span class="back-btn-text">تعديل العنوان</span>
      </a>
      
      <br>
      <h2>اختر باقتك</h2>
      <form action="{{route('subscribe.post')}}" method="post" class="sub-form">
        @csrf
        <div class="sub-form-group">
          @php
          $planSettings = App\Models\Plan::all();
          if(isset($id)){
            $selectedPlanId = $id;
          }else{
            $selectedPlanId = null;
          }
          @endphp
          <label for="package">نوع الباقة</label>
          <select id="package" name="plan_id" required>
            <option value="" disabled {{ is_null($selectedPlanId) ? 'selected' : '' }}>اختر الباقة المناسبة</option>
            @foreach ($planSettings as $planSetting)
            <option value="{{ $planSetting->id }}" data-price="{{ $planSetting->price }}" {{ $planSetting->id == $selectedPlanId ? 'selected' : '' }}>{{ $planSetting->name }}</option>
            @endforeach
          </select>
        </div>

        <div class="sub-form-group">
          <label for="duration">مدة الاشتراك</label>
          <select id="duration" name="subscription_time" required>
            <option value="" selected disabled>اختر المدة المناسبة</option>
            @php
              $planSettings = App\Models\PlanSetting::all();
            @endphp
            @foreach ($planSettings as $planSetting)
              @foreach ($planSetting->subscription_time as $timeOption)
                <option value="{{ $timeOption['name'] }}" data-price="{{ $timeOption['price'] }}" data-days="{{ $timeOption['time'] }}">{{ $timeOption['name'] }} ({{ $timeOption['time'] }} أيام)</option>
              @endforeach
            @endforeach
          </select>
          <input type="hidden" id="sub_days" name="sub_days" value="">

          <script>
            document.addEventListener('DOMContentLoaded', function() {
              const durationSelect = document.getElementById('duration');
              const subDaysInput = document.getElementById('sub_days');

              function updateSubDays() {
                const selectedOption = durationSelect.options[durationSelect.selectedIndex];
                const days = selectedOption ? selectedOption.dataset.days : '';
                subDaysInput.value = days;
              }

              durationSelect.addEventListener('change', updateSubDays);
              updateSubDays(); // Initialize on page load
            });
          </script>
        </div>

        <div class="sub-form-group">
          <label for="meals">الوجبات اليومية</label>
          <select id="meals" name="meals_count" required>
            <option value="" selected disabled>اختر الوجبات المناسبة</option>
            @foreach ($planSettings as $planSetting)
              @foreach ($planSetting->meals_count as $mealOption)
                <option value="{{ $mealOption['name'] }}" data-price="{{ $mealOption['price'] }}">{{ $mealOption['name'] }} ({{ $mealOption['count'] }} وجبات)</option>
              @endforeach
            @endforeach
          </select>
        </div>

        <div class="sub-form-group">
          <label for="protein">أدخل الوزن المراد الوصول إليه </label>
          <input type="textarea" placeholder="ادخل وزنك بالكيلوجرام" name="weight" required>
        </div>
        <div class="sub-form-group">
            <label for="carb"> وزن الكربوهيدرات    </label>
            <select id="carb" name="carb_weight" required>
              <option value="" selected disabled>اختر وزن الكربوهيدرات</option>
              @foreach ($planSettings as $planSetting)
              @foreach ($planSetting->carb_weight as $deliveryOption)
              <option data-price="{{ $deliveryOption['price'] }}" value="{{ $deliveryOption['name'] }}" >{{ $deliveryOption['name'] }}</option>
              @endforeach
              @endforeach
            </select>        </div>
        <div class="sub-form-group">
          <label for="protein"> وزن البروتين    </label>
          <select id="protein" name="protein_weight" required>
            <option value="" selected disabled>اختر  وزن  البروتين</option>
            @foreach ($planSettings as $planSetting)
            @foreach ($planSetting->protein_weight as $deliveryOption)
            <option data-price="{{ $deliveryOption['price'] }}" value="{{ $deliveryOption['name'] }}" >{{ $deliveryOption['name'] }}</option>
            @endforeach
            @endforeach
          </select>        </div>
        <div class="sub-form-group">
          <label for="delivery">طريقة التوصيل</label>
          <select id="delivery" name="delivery_way" required>
            <option value="" selected disabled>اختر طريقة التوصيل المناسبة</option>
            @foreach ($planSettings as $planSetting)
            @foreach ($planSetting->delivery_way as $deliveryOption)
            <option value="{{ $deliveryOption['name'] }}" >{{ $deliveryOption['name'] }}</option>
            @endforeach
            @endforeach
          </select>
        </div>

        <div class="sub-form-group">
          <label for="protein">أدخل ملاحظاتك </label>
          <input type="textarea" placeholder="ادخل ملاحظاتك" name="notes" required>
        </div>

        <div class="sub-form-notes">
          <p class="sub-note">• أدخل ملاحظاتك مثل الاطعم التي لديك حساسية منها البهارات التي لا تريدها , إلخ...    </p>
          <p class="sub-note">• يوم الجمعة عطلة رسمية للتوصيل</p>
          <p class="sub-note">• لا يمكن إلغاء الاشتراك أو استرداد المبلغ بعد الدفع</p>
        </div>

        <div class="sub-price-summary">
          <div class="sub-price-row">
            <span>قيمة الاشتراك</span>
            <span id="subscription-price">0 ريال</span>
          </div>
          <div class="sub-price-row">
            <span>سعر التوصيل</span>
            @php
$userAddress =  (array) json_decode(auth()->user()->address);
$settings = App\Models\Setting::first();
$mapLayers = $settings->mapLayers;
$areasSetting = json_decode($mapLayers[0]['shape'], true) ?? [];

$deliveryPrice = 0;

if (!function_exists('pointInPolygon')) {
    function pointInPolygon($point, $polygon) {
        $x = $point['lat'];
        $y = $point['lng'];
        $inside = false;
        $verticesCount = count($polygon);
        $j = $verticesCount - 1;

        for ($i = 0; $i < $verticesCount; $j = $i++) {
            $xi = $polygon[$i]['lat'];
            $yi = $polygon[$i]['lng'];
            $xj = $polygon[$j]['lat'];
            $yj = $polygon[$j]['lng'];

            $intersect = (($yi > $y) != ($yj > $y)) &&
                ($x < ($xj - $xi) * ($y - $yi) / ($yj - $yi) + $xi);
            if ($intersect) {
                $inside = !$inside;
            }
        }

        return $inside;
    }
}

foreach ($areasSetting as $area) {
    if ($area['type'] === 'polygon' && pointInPolygon($userAddress, $area['paths'])) {
        $deliveryPrice = $area['price'];
        break;
    }
}
@endphp
            <span id="delivery-price">{{ $deliveryPrice }} ريال</span>

          </div>
          <div class="sub-price-row sub-total">
            <span>المجموع النهائي</span>
            <span id="total-price">0 ريال</span>
          </div>
        </div>


        <script>
          document.addEventListener('DOMContentLoaded', function() {
            const packageSelect = document.getElementById('package');
            const proteinSelect = document.getElementById('protein');
            const carbSelect = document.getElementById('carb');

            const durationSelect = document.getElementById('duration');
            const mealsSelect = document.getElementById('meals');
            const deliverySelect = document.getElementById('delivery');
            const subscriptionPriceElement = document.getElementById('subscription-price');
            const totalPriceElement = document.getElementById('total-price');
            const totalHiddenInput = document.getElementById('total-hidden');
            const subDaysInput = document.getElementById('sub_days');

            function updateTotalPrice() {
              const packagePrice = parseFloat(packageSelect.options[packageSelect.selectedIndex]?.dataset.price || 0);
              const durationPrice = parseFloat(durationSelect.options[durationSelect.selectedIndex]?.dataset.price || 0);
              const mealsPrice = parseFloat(mealsSelect.options[mealsSelect.selectedIndex]?.dataset.price || 0);
              const carbPrice = parseFloat(carbSelect.options[carbSelect.selectedIndex]?.dataset.price || 0);
              const proteinPrice = parseFloat(proteinSelect.options[proteinSelect.selectedIndex]?.dataset.price || 0);

              const deliveryPrice = @php echo $deliveryPrice; @endphp;
              const totalPrice = packagePrice + durationPrice + mealsPrice + proteinPrice + carbPrice;
              subscriptionPriceElement.textContent = `${totalPrice} ريال`;
              totalPriceElement.textContent = `${totalPrice + deliveryPrice} ريال`;
            }

            function updateSubDays() {
              const selectedOption = durationSelect.options[durationSelect.selectedIndex];
              const days = selectedOption ? selectedOption.dataset.days : '';
              subDaysInput.value = days;
            }

            // Trigger the price update on page load
            updateTotalPrice();

            packageSelect.addEventListener('change', updateTotalPrice);
            durationSelect.addEventListener('change', updateTotalPrice);
            mealsSelect.addEventListener('change', updateTotalPrice);
            protein.addEventListener('change', updateTotalPrice);
            carbSelect.addEventListener('change', updateTotalPrice);

            deliverySelect.addEventListener('change', updateTotalPrice);
            durationSelect.addEventListener('change', updateSubDays);

            updateSubDays(); // Initialize on page load
          });
        </script>

        <button type="submit" class="sub-btn">اشترك الآن</button>
      </form>
    </div>
  </main>




  <script>
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.nav-links');
    const body = document.querySelector('body');

    hamburger.addEventListener('click', () => {
      navLinks.classList.toggle('active');
      hamburger.classList.toggle('active');
      body.style.overflow = navLinks.classList.contains('active') ? 'hidden' : 'auto';
    });

    // Price calculation
    const prices = {
      weekly: {
        150: {
          1: 132,
          2: 265,
          3: 398
        },
        200: {
          1: 157,
          2: 314,
          3: 470
        }
      },
      monthly: {
        150: {
          1: 494,
          2: 986,
          3: 1480
        },
        200: {
          1: 583,
          2: 1186,
          3: 1749
        }
      }
    };

    const form = document.querySelector('.sub-form');
    const subscriptionPriceElement = document.getElementById('subscription-price');
    const totalPriceElement = document.getElementById('total-price');

    function calculatePrice() {
      const duration = form.duration.value;
      const meals = parseInt(form.meals.value);
      const protein = form.protein.value;

      let price = 0;

      if (duration === '7') {
        price = prices.weekly[protein][meals];
      } else if (duration === '26') {
        price = prices.monthly[protein][meals];
      }

      subscriptionPriceElement.textContent = `${price} ريال`;
      totalPriceElement.textContent = `${price} ريال`;
    }

    // Add event listeners to form elements
    form.duration.addEventListener('change', calculatePrice);
    form.meals.addEventListener('change', calculatePrice);
    form.protein.addEventListener('change', calculatePrice);

    // Initial calculation
    calculatePrice();
  </script>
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
@include('components.chat')
</body>
</html>
@else
  <div class="sub-section" style="display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f8f9fa;">
    <div class="sub-container" style="text-align: center; background: #fff; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
      <h2 style="font-size: 24px; color: #333; margin-bottom: 20px;">انت مشترك بالفعل لا يمكنك الاشتراك مره اخري</h2>
      <p style="font-size: 18px; color: #666;">إذا اردت تغيير النظام يرجى التواصل مع الدعم او الانتظار حتى نهاية الاشتراك</p>
    </div>
  </div>
@endif
