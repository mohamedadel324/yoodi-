<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>

    
        <script src="https://unpkg.com/@tailwindcss/browser@4"></script>

</head>
<body style="background: linear-gradient(120deg, #b3b1b8, #21df1a);" class="min-h-screen flex items-center justify-center p-4">
  <main class="w-full max-w-lg bg-white rounded-xl shadow-2xl overflow-hidden">
    <div class="p-8">
      <h2 class="text-3xl font-bold text-center text-gray-800 mb-8">تسجيل الدخول</h2>
      
      <form action="{{ route('login') }}" method="post" class="space-y-6">
          @csrf
        <div class="space-y-2">
          <label for="email" class="block text-lg font-semibold text-gray-700"> رقم الهاتف</label>
          <div class="relative">
            <input type="text" id="email" name="phone" required 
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
  class="w-full py-3 px-6 border border-transparent rounded-lg shadow-lg text-lg font-bold text-white hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transform transition hover:scale-105">
  تسجيل الدخول
</button>

        <div class="mt-6 grid grid-cols-2 gap-4">
          <a href="{{route('forgot-password')}}" class="text-center text-indigo-600 hover:text-indigo-800 text-md font-semibold">
            نسيت كلمة المرور؟
          </a>
          <div class="text-center text-md">
            <span class="text-gray-600">ليس لديك حساب؟</span>
            <a href="{{route('signup')}}" class="text-indigo-600 hover:text-indigo-800 font-semibold mr-1">
              سجل الآن
            </a>
          </div>
        </div>
      </form>
    </div>
  </main>
  
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  @if (session('success'))
  <script>
    Swal.fire({
      icon: 'success',
      title: 'تم التسجيل بنجاح!',
      text: '{{ session('success') }}',
      confirmButtonText: 'حسناً',
      customClass: {
        title: 'swal-title',
        htmlContainer: 'swal-html-container',
        confirmButton: 'swal-confirm-button'
      }
    });
  </script>
  @endif

  @if ($errors->any())
  <script>
    Swal.fire({
      icon: 'error',
      title: 'Oops...',
      html: '{!! implode(' < br > ', $errors->all()) !!}',
      confirmButtonText: 'حسناً',
      customClass: {
        title: 'swal-title',
        htmlContainer: 'swal-html-container',
        confirmButton: 'swal-confirm-button'
      }
    });
  </script>
  @endif
</body>
</html>