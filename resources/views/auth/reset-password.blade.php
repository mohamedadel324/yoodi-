<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>
@include('includes.head')
</head>
<body>


  <main class="signup-section">
    <div class="signup-container">
      <h2>اعادة تعين كلمة المرور</h2>
      <form action="{{route('reset-password.post')}}" method="post" class="signup-form">
        @csrf
        <input type="hidden" name="token" value="{{$id}}">
        <div class="form-group">
          <label for="password">كلمة المرور الجديدة</label>
          <input type="password" id="password" name="password" required>
        </div>

        <button type="submit" class="signup-btn">اعادة تعين كلمة المرور</button>

      </form>
    </div>
  </main>

</body>
</html>
