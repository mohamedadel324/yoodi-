<!DOCTYPE html>
<html lang="en" dir="rtl">

<head>
@include('includes.head')
</head>

<body>
  @include('includes.header')


  <!-- Dishes Section -->
  <section class="dishes fade-in">
    <h2>باقاتنا المميزة</h2>
    <div class="dish-list">
        @php
            $plans = App\Models\Plan::all();
        @endphp
        @foreach ($plans as $plan)
        <!------------------------------------------------------------------>
        <div class="dish-item scale-in">
            <img src="{{asset('storage/'.$plan->image)}}" alt="{{$plan->name}}">
            <h3 class="dish-title">{{$plan->name}}</h3>
            <p class="dish-description">{{$plan->description}}</p>
            <p class="dish-price">{{$plan->price}} ريال</p>
            <a href="{{route('subscribe', $plan->id)}}" class="add-btn">أختر الآن</a>
        </div>
        @endforeach
        <!------------------------------------------------------------------>

    </div>
  </section>

  @include('includes.footer')
  
  @include('components.chat')
  
  <script src="includes/js/script.js"></script>
</body>

</html>
