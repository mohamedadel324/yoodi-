<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>
  <meta charset="UTF-8">
@include('includes.head')
  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>
<body>
  <main>
    <section class="forgot-password">
      <div class="forgot-password-container">
        <h2>نسيت كلمة المرور</h2>
        <div class="form-group">
          <div class="email-group">
            <label for="phone">رقم الجوال</label>
            <input type="text" id="phone" placeholder="ادخل رقم الجوال" required>
            <button id="sendCode" class="send-code-btn">إرسال الرمز</button>
          </div>
          <div class="otp-group">
            <label for="otp">رمز التحقق</label>
            <input type="text" id="otp" placeholder="أدخل رمز التحقق" maxlength="6" required>
          </div>
          <button id="confirm" class="confirm-btn" style="margin-top: 10px;">تأكيد</button>
        </div>
      </div>
    </section>
  </main>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
  document.addEventListener('DOMContentLoaded', function() {
    const sendCodeBtn = document.getElementById('sendCode');
    const phoneInput = document.getElementById('phone');
    const otpInput = document.getElementById('otp');
    const confirmBtn = document.getElementById('confirm');

    let timer;
    let countdown = 30;
    sendCodeBtn.addEventListener('click', function() {
      console.log(phoneInput.value);
      if (phoneInput.value) {
        sendCodeBtn.disabled = true;
        startTimer();

        axios.post('/api/forgot-password', {
          phone: phoneInput.value
        })
        .then(response => {
          Swal.fire({
            title: 'تم إرسال الرمز إلى الواتساب الخاص بك بنجاح',
            icon: 'success'
          });
          console.log(response);
        })
        .catch(error => {
          console.log(error);
          Swal.fire({
            title: 'رقم الهاتف غير موجود',
            icon: 'error'
          });
          sendCodeBtn.disabled = false;
          sendCodeBtn.textContent = 'إرسال الرمز';
          clearInterval(timer);
          countdown = 30;
        });
      }
    });

    function startTimer() {
      sendCodeBtn.textContent = `انتظر ${countdown} ثانية`;

      timer = setInterval(() => {
        countdown--;
        sendCodeBtn.textContent = `انتظر ${countdown} ثانية`;

        if (countdown <= 0) {
          clearInterval(timer);
          sendCodeBtn.disabled = false;
          sendCodeBtn.textContent = 'إرسال الرمز';
          countdown = 30;
        }
      }, 1000);
    }

    confirmBtn.addEventListener('click', function() {
      if (phoneInput.value && otpInput.value) {
        axios.post('/api/verify-password', {
          phone: phoneInput.value,
          otp: otpInput.value
        })
        .then(response => {
          window.location.href = `/reset-password/${response.data.token}`;
        });
      }
    });
  });
  </script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({
      title: 'يجب أن يكون رقمك مسجل في واتساب',
      text: 'يرجى التأكد من أن رقم هاتفك مسجل في واتساب.',
      icon: 'warning',
      confirmButtonText: 'حسناً'
    });
  });
</script>
</body>
</html>
