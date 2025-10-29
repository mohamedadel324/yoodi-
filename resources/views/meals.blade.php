<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
@include('includes.head')
</head>
<body>
  <div style="height: 50px;"></div>
  <div class="meal-selection">
    <div class="meal-type-toggle">
      <button class="toggle-btn active" onclick="toggleMealType('daily')">وجبات يومية</button>
      {{-- <button class="toggle-btn" onclick="toggleMealType('weekly')">وجبات أسبوعية</button> --}}
    </div>

    <div class="meals-grid" id="meals-container">
      <!-- Meal cards will be dynamically added here -->

      {{-- <div class="cart-badge" id="cart-badge">0</div> --}}
    {{-- </div>
    <button class="confirm-meals-btn" onclick="confirmMeals()">تأكيد الوجبات</button>
  </div> --}}
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  @php
    $userSubscribe = \App\Models\UserSubscribe::where('user_id', auth()->id())->first();
    $meals = $userSubscribe ? \App\Models\Meal::where('plan_id', $userSubscribe->plan_id)->where('is_active', true)->get() : collect();
  @endphp
@if($meals->count() > 0)
  <script>

    const meals = {
daily: [
    @foreach ($meals as $meal)
    {
        id: '{{ $meal->id }}',
        image: '{{ asset('storage/' . $meal->image) }}',
        title: '{{ $meal->name }}',
        description: "{{ $meal->description }}",
        calories: '{{ $meal->calories }}',
        protien: '{{ $meal->protien }}',
        carbs: '{{ $meal->carbs }}',
        fat: '{{ $meal->fat }}',
        fiber: '{{ $meal->fiber }}'
    },
    @endforeach
],

      // weekly: [
      //   {
      //     image: 'https://via.placeholder.com/150',
      //     title: 'باقة الدجاج الأسبوعية',
      //     description: 'تشكيلة متنوعة من وجبات الدجاج الصحية'
      //   },
      //   {
      //     image: 'https://via.placeholder.com/150',
      //     title: 'باقة السمك الأسبوعية',
      //     description: 'مجموعة متنوعة من الأسماك الطازجة'
      //   },
      //   // Add more weekly meals
      // ]
    };

    let cartCount = 0;
    let currentType = 'daily';

    function renderMeals(type) {
      const container = document.getElementById('meals-container');
      container.innerHTML = '';

      meals[type].forEach(meal => {
        console.log(meal);
        const card = document.createElement('div');
        card.className = 'meal-card';
        card.innerHTML = `
          <img src="${meal.image}" alt="${meal.title}" class="meal-image">
          <div class="meal-info">
            <h3 class="meal-title">${meal.title}</h3>
            <p class="meal-description">${meal.description}</p>
            <button class="add-btn" onclick="orderMeal('${meal.id}')">طلب</button>
            <button class="info-btn" onclick="showMealInfo('${meal.title}', '${meal.description}', '${meal.calories}', '${meal.protien}', '${meal.carbs}', '${meal.fat}', '${meal.fiber}')">
              <i class="fas fa-info-circle" style="font-size: 1.2em; color: #007bff;"></i>
            </button>          </div>
        `;
        container.appendChild(card);
      });
    }
    function orderMeal(mealId) {
      Swal.fire({
        title: 'أضف ملاحظاتك',
        input: 'textarea',
        inputPlaceholder: 'اكتب ملاحظاتك هنا...',
        showCancelButton: true,
        confirmButtonText: 'طلب',
        cancelButtonText: 'إلغاء',
        customClass: {
          popup: 'swal-popup',
          title: 'swal-title',
          content: 'swal-content',
          confirmButton: 'swal-confirm-btn',
          cancelButton: 'swal-cancel-btn'
        },
        preConfirm: (notes) => {
          return new Promise((resolve) => {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `{{ route('order') }}`;
            form.innerHTML = `
              @csrf
              <input type="hidden" name="meal_id" value="${mealId}">
              <input type="text" name="notes" value="${notes}" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; margin-top: 10px;">
            `;
            document.body.appendChild(form);
            form.submit();
            resolve();
          });
        }
      });
    }
    function showMealInfo(title, description, calories, protien, carbs, fat, fiber) {
      Swal.fire({
               title: `<strong>${title}</strong>`,
        html: `
          <p><strong>الوصف :</strong> ${description}</p>
          <p><strong>السعرات الحرارية :</strong> ${calories}</p>
          <p><strong>البروتين لكل 100 جرام :</strong> ${protien}</p>
          <p><strong>الكربوهيدرات لكل 100 جرام :</strong> ${carbs}</p>
          <p><strong>الدهون لكل 100 جرام :</strong> ${fat}</p>
          <p><strong>الألياف لكل 100 جرام :</strong> ${fiber}</p>
        `,
        icon: 'info',
        confirmButtonText: 'حسناً',
        customClass: {
          popup: 'swal-popup',
          title: 'swal-title',
          content: 'swal-content',
          confirmButton: 'swal-confirm-btn'
        }
      });
    }

    function toggleMealType(type) {
      currentType = type;
      document.querySelectorAll('.toggle-btn').forEach(btn => {
        btn.classList.remove('active');
      });
      event.target.classList.add('active');
      renderMeals(type);
    }

    function addToCart() {
      cartCount++;
      const badge = document.getElementById('cart-badge');
      badge.textContent = cartCount;
      badge.style.animation = 'none';
      badge.offsetHeight; // Trigger reflow
      badge.style.animation = 'bounce 0.5s ease';
    }

    function confirmMeals() {
      if (cartCount > 0) {
        window.location.href = 'check-out.html';
      } else {
        alert('الرجاء إضافة وجبة واحدة على الأقل إلى السلة');
      }
    }

    // Initial render
    renderMeals('daily');
  </script>
  @else
    <div style="text-align: center; margin-top: 20px;" class="no-meals-message">
      <p>لا يوجد وجبات متاحة حالياً لهذه الخطة</p>
    </div>
  @endif
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if (session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            title: 'تم إرسال طلبك بنجاح',
            icon: 'success',
            confirmButtonText: 'حسنًا'
        }).then((result) => {
            if (result.isConfirmed) {
                // Redirect to the profile page
                window.location.href = '/profile'; // Replace '/profile' with the actual profile URL
            }
        });
    });
</script>

@endif
  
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
</body>
</html>
