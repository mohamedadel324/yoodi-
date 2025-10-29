@php
    $user_id = $getRecord()->id;
    $userSubscribe = \App\Models\UserSubscribe::where('user_id', $user_id)->first();
    $mealCount = $userSubscribe->meals_count_number ?? 0;
    $user = \App\Models\User::find($user_id);

    $todayMeals = json_decode($user->today, true) ?? [];
    $tomorrowMeals = json_decode($user->tommorow, true) ?? [];
@endphp

<div>
    <h3>وجبات اليوم</h3>
    <form id="todayMealsForm">
        @for ($i = 1; $i <= $mealCount; $i++)
            <label>
                <input
                    type="checkbox"
                    name="today_meals[]"
                    value="{{ $i }}"
                    onchange="updateMeals('today')"
                    @if(is_array($todayMeals) && in_array(strval($i), $todayMeals)) checked @endif>
                الوجبة {{ $i }}
            </label>
            <br>
        @endfor
    </form>
</div>
<br>
<br>

<div>
    <h3>وجبات الغد</h3>
    <form id="tomorrowMealsForm">
        @for ($i = 1; $i <= $mealCount; $i++)
            <label>
                <input
                    type="checkbox"
                    name="tomorrow_meals[]"
                    value="{{ $i }}"
                    onchange="updateMeals('tomorrow')"
                    @if(is_array($tomorrowMeals) && in_array(strval($i), $tomorrowMeals)) checked @endif>
                الوجبة {{ $i }}
            </label>
            <br>
        @endfor
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
    function updateMeals(type) {
        const form = document.getElementById(type + 'MealsForm');
        const checkboxes = form.querySelectorAll('input[type="checkbox"]:checked');
        const selectedValues = Array.from(checkboxes).map(cb => cb.value);

        const formData = new FormData();
        formData.append('user_id', '{{ $user_id }}');
        formData.append(type + '_meals', JSON.stringify(selectedValues));

        const url = type === 'today'
            ? '{{ route("checkbox-today") }}'
            : '{{ route("checkbox-tomorrow") }}';

        axios.post(url, formData, {
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'multipart/form-data'
            }
        })
        .then(response => {
            if(response.data.success) {
                console.log(response.data.success);
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }
    </script>
