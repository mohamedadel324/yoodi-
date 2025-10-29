<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  @include('includes.head')
  <style>
    .error-container {
      text-align: center;
      padding: 100px 20px;
      min-height: 70vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }

    .error-code {
      font-size: 120px;
      color: #54b948;
      margin-bottom: 20px;
    }

    .error-message {
      font-size: 24px;
      color: #333;
      margin-bottom: 30px;
    }

    .back-home {
      background-color: #54b948;
      color: white;
      padding: 12px 30px;
      border-radius: 25px;
      text-decoration: none;
      transition: background-color 0.3s;
    }

    .back-home:hover {
      background-color: #458e3a;
    }
  </style>
</head>
<body>
  <div class="error-container">
    <div class="error-code">404</div>
    <div class="error-message">عذراً، الصفحة التي تبحث عنها غير موجودة</div>
    <a href="{{route('index')}}" class="back-home">العودة للصفحة الرئيسية</a>
  </div>

  @include('includes.footer')
</body>
</html>
