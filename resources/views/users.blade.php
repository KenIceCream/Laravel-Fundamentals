@foreach($users as $user)
   First name: {{ $user -> firstname }} <br>
   Last name: {{ $user -> lastname }} <br>
   Email: {{ $user -> email }}

@endforeach