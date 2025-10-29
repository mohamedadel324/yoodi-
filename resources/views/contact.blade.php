<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>
  @include('includes.head')
</head>
<body>
  @include('includes.header')


  <section class="contact">
      <br>
      <br>
      <br>
    <div class="contact-content">
      <h2>اتصل بنا</h2>
      <p>نحن هنا للإجابة على استفساراتك. يمكنك التواصل معنا من خلال النموذج أدناه</p>

      <div class="contact-container">
        <div class="contact-info">
          <div class="info-item">
            <i class="fas fa-phone"></i>
            <h3>اتصل بنا</h3>
            <p style="direction: ltr;">00966545460076</p>
          </div>

          <div class="info-item">
            <i class="fas fa-envelope"></i>
            <h3>راسلنا</h3>
            <p>info@yoodydiet.com</p>
          </div>

          <div class="info-item">
            <i class="fas fa-map-marker-alt"></i>
            <h3>موقعنا</h3>
            <p>الرياض، المملكة العربية السعودية</p>
          </div>
        </div>

        <form action="{{route('contact')}}" method="post" class="contact-form">
          @csrf
          <div class="form-group">
            <input type="text" placeholder="الاسم الكامل" name="name" required>
          </div>
          <div class="form-group">
            <input type="email" placeholder="البريد الإلكتروني" name="email" required>
          </div>
          <div class="form-group">
            <input type="tel" placeholder="رقم الهاتف" name="phone" required>
          </div>
          <div class="form-group">
            <textarea placeholder="رسالتك" name="message" required></textarea>
          </div>
          <button type="submit" class="submit-btn">إرسال</button>
        </form>
      </div>
    </div>

  </section>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if (session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: 'تم إرسال رسالتك بنجاح',
                icon: 'success',
                confirmButtonText: 'حسنًا'
            });
        });
    </script>
@endif

@include('includes.footer')
@include('components.chat')

<script src="includes/js/script.js"></script>
</body>
</html>
